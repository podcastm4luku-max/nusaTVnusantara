<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NusaTvPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_all_public_tv_pages_render_successfully(): void
    {
        $routes = [
            '/',
            '/live',
            '/berita',
            '/kategori/detik-news',
            '/berita/nusa-tv-indonesia-hadirkan-siaran-digital-24-jam-detik-ambon',
            '/program-tv',
            '/program/detik-news',
            '/program/dialog-maluku',
            '/program/bincang-ambon',
            '/program/cerita-maluku',
            '/program/sport-maluku',
            '/program/ekonomi-daerah',
            '/program/dialog-publik',
            '/jadwal-siaran',
            '/jadwal-siaran?hari=monday',
            '/video',
            '/video/detik-news-pagi-laporan-utama-maluku',
            '/tentang-kami',
            '/kontak',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200, "Failed rendering URI: {$uri}");
            $response->assertSee('NUSA', false);
        }
    }

    public function test_homepage_and_live_page_embed_live_detikambon(): void
    {
        \App\Models\BroadcastSetting::setValue('vps_last_heartbeat', \Carbon\Carbon::now('Asia/Jayapura')->toIso8601String(), 'playout');

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Buka Langsung di YouTube', false)
            ->assertDontSee('https://www.youtube.com/@detikambon', false)
            ->assertSee('LIVE ON AIR', false)
            ->assertSee('DETIK NEWS', false)
            ->assertSee('DIALOG MALUKU', false);

        $this->get('/live')
            ->assertOk()
            ->assertDontSee('https://www.youtube.com/@detikambon', false)
            ->assertDontSee('Auto Playout Rundown', false)
            ->assertDontSee('Tayangan Ulang Terbaru', false)
            ->assertDontSee('Siaran Langsung NUSA TV', false)
            ->assertSee('tvFullscreen: true', false)
            ->assertSee('animate-marquee', false)
            ->assertSee('BREAKING', false);

        $this->getJson('/api/broadcast/live-status')
            ->assertOk()
            ->assertJsonPath('encoder_online', true);
    }

    public function test_contact_redaksi_form_saves_message(): void
    {
        $response = $this->post('/kontak', [
            'name' => 'Budi Pattimura',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
            'subject' => 'Rilis Kegiatan Ambon',
            'message' => 'Mohon liputan kegiatan festival budaya di Kota Ambon.',
        ]);

        $response->assertRedirect('/kontak');
        $this->assertDatabaseHas('contact_messages', [
            'email' => 'budi@example.com',
            'subject' => 'Rilis Kegiatan Ambon',
        ]);
    }

    public function test_playout_api_endpoints_work_with_token(): void
    {
        $this->getJson('/api/broadcast/live-status')
            ->assertOk()
            ->assertJsonStructure(['station', 'server_time_wit', 'live_url', 'playout_status', 'on_air', 'next_up']);

        // Unauthorized without token
        $this->getJson('/api/playout/status')->assertStatus(401);

        $headers = ['X-Playout-Token' => env('PLAYOUT_API_TOKEN', 'nusatv-ambon-playout-2026')];

        $this->getJson('/api/playout/status', $headers)
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('srt.port', 10000);

        $this->getJson('/api/playout/rundown', $headers)
            ->assertOk()
            ->assertJsonPath('ok', true);

        $this->get('/api/playout/playlist.m3u?token=' . $headers['X-Playout-Token'])
            ->assertOk()
            ->assertSee('#EXTM3U', false);

        $this->postJson('/api/playout/heartbeat', [
            'program_name' => 'Detik News Pagi',
            'metrics_summary' => 'CPU 18%, Bitrate 4000 kbps',
        ], $headers)->assertOk()->assertJsonPath('ok', true);
    }

    public function test_filament_admin_and_control_room_accessible_for_admin(): void
    {
        $admin = User::query()->where('email', 'admin@detikambon.com')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk();

        $this->actingAs($admin)
            ->get('/admin/control-room')
            ->assertOk()
            ->assertSee('NUSA TV INDONESIA', false)
            ->assertSee('AUTO PLAYOUT', false);

        $this->actingAs($admin)
            ->get('/admin/broadcast-settings-page')
            ->assertOk();

        $adminResources = [
            '/admin/news-articles',
            '/admin/tv-programs',
            '/admin/videos',
            '/admin/breaking-news',
            '/admin/categories',
            '/admin/broadcast-schedules',
            '/admin/media-assets',
            '/admin/playout-playlists',
            '/admin/broadcast-logs',
            '/admin/team-members',
            '/admin/redaksi-contacts',
            '/admin/footer-settings',
            '/admin/contact-messages',
            '/admin/users',
        ];

        foreach ($adminResources as $uri) {
            $this->actingAs($admin)
                ->get($uri)
                ->assertStatus(200, "Failed rendering Filament resource: {$uri}");
        }

        $this->actingAs($admin)
            ->get('/admin/news-articles/create')
            ->assertOk()
            ->assertSee('Video Berita (Maks. 1 GB)', false);
    }

    public function test_news_article_with_video_is_playable_on_homepage_and_detail(): void
    {
        $article = \App\Models\NewsArticle::query()->firstOrFail();
        $article->update([
            'video_file' => 'news-videos/liputan-ambon.mp4',
            'video_caption' => 'Liputan Video Eksklusif Ambon',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('VIDEO BERITA', false)
            ->assertSee('liputan-ambon.mp4', false);

        $this->get('/berita/' . $article->slug)
            ->assertOk()
            ->assertSee('<video controls', false)
            ->assertSee('liputan-ambon.mp4', false)
            ->assertSee('Liputan Video Eksklusif Ambon', false);
    }

    public function test_chunked_video_upload_assembles_file_without_php_ini_limit_errors(): void
    {
        $admin = User::query()->where('email', 'admin@detikambon.com')->firstOrFail();

        $chunk1 = \Illuminate\Http\UploadedFile::fake()->createWithContent('clip.mp4', str_repeat('A', 2048));
        $chunk2 = \Illuminate\Http\UploadedFile::fake()->createWithContent('clip.mp4', str_repeat('B', 2048));

        $uploadId = 'test_vid_' . uniqid();

        $this->actingAs($admin)
            ->postJson('/admin/upload-video-chunk', [
                'chunk' => $chunk1,
                'upload_id' => $uploadId,
                'chunk_index' => 0,
                'total_chunks' => 2,
                'file_name' => 'gemini_generated_video.mp4',
                'file_size' => 4096,
                'directory' => 'news-videos',
            ])
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('done', false);

        $final = $this->actingAs($admin)
            ->postJson('/admin/upload-video-chunk', [
                'chunk' => $chunk2,
                'upload_id' => $uploadId,
                'chunk_index' => 1,
                'total_chunks' => 2,
                'file_name' => 'gemini_generated_video.mp4',
                'file_size' => 4096,
                'directory' => 'news-videos',
            ])
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('done', true);

        $savedPath = $final->json('path');
        $this->assertStringStartsWith('news-videos/', $savedPath);

        $fullPath = storage_path('app/public/' . $savedPath);
        $this->assertFileExists($fullPath);
        $this->assertSame(4096, filesize($fullPath));

        @unlink($fullPath);
        @unlink(public_path('storage/' . $savedPath));
    }

    public function test_admin_database_changes_sync_immediately_to_homepage(): void
    {
        \App\Models\BroadcastSetting::setValue('station_tagline', 'SUARA MALUKU LIVE SYNC', 'station');
        \App\Models\BroadcastSetting::setValue('playout_mode', 'MANUAL', 'playout');

        $playlist = \App\Models\PlayoutPlaylist::query()->where('is_active', true)->firstOrFail();
        \App\Models\PlayoutItem::query()->where('playout_playlist_id', $playlist->id)->update(['status' => 'waiting']);
        $first = $playlist->items()->first();
        $first->update(['title' => 'SIARAN KHUSUS ADMIN', 'status' => 'playing']);

        $this->get('/')
            ->assertOk()
            ->assertSee('SUARA MALUKU LIVE SYNC', false)
            ->assertSee('SIARAN KHUSUS ADMIN', false);

        $this->getJson('/api/broadcast/live-status')
            ->assertOk()
            ->assertJsonPath('on_air.program_name', 'SIARAN KHUSUS ADMIN')
            ->assertJsonPath('playout_mode', 'MANUAL');
    }

    public function test_visitor_counter_starts_at_zero_and_increments_on_click(): void
    {
        $this->assertSame(0, (int) \App\Models\PageVisit::query()->sum('views_count'));

        $this->get('/')->assertOk();
        $this->assertSame(1, (int) \App\Models\PageVisit::query()->sum('views_count'));

        $this->get('/live')->assertOk();
        $this->assertSame(2, (int) \App\Models\PageVisit::query()->sum('views_count'));
    }

    public function test_playout_playlist_with_videos_syncs_to_player_and_wit_schedule(): void
    {
        $nowWit = \Carbon\Carbon::create(2026, 12, 16, 14, 15, 0, 'Asia/Jayapura');
        \Carbon\Carbon::setTestNow($nowWit);

        try {
            $playlist = \App\Models\PlayoutPlaylist::query()->create([
                'name' => 'Rundown Siaran Siang 16 Des',
                'broadcast_date' => '2026-12-16',
                'mode' => 'auto',
                'is_loop' => true,
                'is_active' => true,
                'status' => 'scheduled',
            ]);

            $item1 = \App\Models\PlayoutItem::query()->create([
                'playout_playlist_id' => $playlist->id,
                'title' => 'Detik News Siang Spesial',
                'item_type' => 'program',
                'scheduled_start' => '14:00:00',
                'scheduled_end' => '15:00:00',
                'video_file' => 'playout-media/detik-news-siang.mp4',
                'sort_order' => 1,
                'status' => 'waiting',
            ]);

            $item2 = \App\Models\PlayoutItem::query()->create([
                'playout_playlist_id' => $playlist->id,
                'title' => 'Dialog Maluku Sore',
                'item_type' => 'program',
                'scheduled_start' => '15:00:00',
                'scheduled_end' => '16:00:00',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'sort_order' => 2,
                'status' => 'waiting',
            ]);

            // Old seeded playlists should automatically become inactive
            $this->assertSame(1, \App\Models\PlayoutPlaylist::query()->where('is_active', true)->count());

            // Verify API returns current scheduled video with exact elapsed time (15 minutes = 900 seconds)
            $this->getJson('/api/broadcast/live-status')
                ->assertOk()
                ->assertJsonPath('on_air.program_name', 'Detik News Siang Spesial')
                ->assertJsonPath('next_up.program_name', 'Dialog Maluku Sore')
                ->assertJsonPath('current_playout_item.id', $item1->id)
                ->assertJsonPath('current_playout_item.has_video', true)
                ->assertJsonPath('current_playout_item.video_type', 'mp4')
                ->assertJsonPath('current_playout_item.elapsed_seconds', 900)
                ->assertJsonPath('current_playout_item.remaining_seconds', 2700)
                ->assertJsonPath('next_playout_item.id', $item2->id)
                ->assertJsonPath('next_playout_item.video_type', 'youtube')
                ->assertJsonPath('next_playout_item.starts_in_seconds', 2700);

            // Verify public pages embed the scheduled playout video and schedule
            $this->get('/')
                ->assertOk()
                ->assertSee('detik-news-siang.mp4', false)
                ->assertSee('Detik News Siang Spesial', false);

            $this->get('/live')
                ->assertOk()
                ->assertSee('detik-news-siang.mp4', false)
                ->assertDontSee('Auto Playout Rundown', false);

            $this->get('/jadwal-siaran')
                ->assertOk()
                ->assertSee('PLAYOUT PLAYLIST AKTIF HARI INI', false)
                ->assertSee('Detik News Siang Spesial', false)
                ->assertSee('Dialog Maluku Sore', false);

            // Verify automatic transition at 15:05:00 WIT -> item2 becomes ON AIR
            \Carbon\Carbon::setTestNow(\Carbon\Carbon::create(2026, 12, 16, 15, 5, 0, 'Asia/Jayapura'));

            $this->getJson('/api/broadcast/live-status')
                ->assertOk()
                ->assertJsonPath('on_air.program_name', 'Dialog Maluku Sore')
                ->assertJsonPath('current_playout_item.id', $item2->id)
                ->assertJsonPath('current_playout_item.video_type', 'youtube')
                ->assertJsonPath('current_playout_item.elapsed_seconds', 300);

            // Verify Control Room renders the playing video cleanly
            $admin = User::query()->where('email', 'admin@detikambon.com')->firstOrFail();
            $this->actingAs($admin)
                ->get('/admin/control-room')
                ->assertOk()
                ->assertSee('Dialog Maluku Sore', false)
                ->assertSee('youtube.com/embed/dQw4w9WgXcQ', false);
        } finally {
            \Carbon\Carbon::setTestNow();
        }
    }

    public function test_chunked_video_upload_supports_playout_media_directory(): void
    {
        $admin = User::query()->where('email', 'admin@detikambon.com')->firstOrFail();
        $chunk = \Illuminate\Http\UploadedFile::fake()->createWithContent('acara.mp4', str_repeat('X', 2048));

        $res = $this->actingAs($admin)
            ->postJson('/admin/upload-video-chunk', [
                'chunk' => $chunk,
                'upload_id' => 'playout_' . uniqid(),
                'chunk_index' => 0,
                'total_chunks' => 1,
                'file_name' => 'berita-siang.mp4',
                'file_size' => 2048,
                'directory' => 'playout-media',
            ])
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('done', true);

        $savedPath = $res->json('path');
        $this->assertStringStartsWith('playout-media/', $savedPath);

        $fullPath = storage_path('app/public/' . $savedPath);
        $this->assertFileExists($fullPath);
        @unlink($fullPath);
        @unlink(public_path('storage/' . $savedPath));
    }

    public function test_chunked_upload_and_playout_support_mp3_audio(): void
    {
        $admin = User::query()->where('email', 'admin@detikambon.com')->firstOrFail();
        $chunk = \Illuminate\Http\UploadedFile::fake()->createWithContent('hiburan-ambon.mp3', str_repeat('M', 2048));

        $res = $this->actingAs($admin)
            ->postJson('/admin/upload-video-chunk', [
                'chunk' => $chunk,
                'upload_id' => 'mp3_' . uniqid(),
                'chunk_index' => 0,
                'total_chunks' => 1,
                'file_name' => 'hiburan-ambon.mp3',
                'file_size' => 2048,
                'directory' => 'playout-media',
            ])
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('done', true);

        $savedPath = $res->json('path');
        $this->assertStringEndsWith('.mp3', $savedPath);

        $nowWit = \Carbon\Carbon::create(2026, 12, 16, 14, 30, 0, 'Asia/Jayapura');
        \Carbon\Carbon::setTestNow($nowWit);

        try {
            $playlist = \App\Models\PlayoutPlaylist::query()->create([
                'name' => 'Playlist Hiburan MP3',
                'broadcast_date' => '2026-12-16',
                'mode' => 'auto',
                'is_loop' => true,
                'is_active' => true,
                'status' => 'scheduled',
            ]);

            \App\Models\PlayoutItem::query()->create([
                'playout_playlist_id' => $playlist->id,
                'title' => 'Hiburan Musik Ambon',
                'item_type' => 'program',
                'scheduled_start' => '14:00:00',
                'scheduled_end' => '17:00:00',
                'video_file' => $savedPath,
                'sort_order' => 1,
                'status' => 'waiting',
            ]);

            $this->getJson('/api/broadcast/live-status')
                ->assertOk()
                ->assertJsonPath('current_playout_item.title', 'Hiburan Musik Ambon')
                ->assertJsonPath('current_playout_item.video_type', 'audio')
                ->assertJsonPath('current_playout_item.has_video', true);
        } finally {
            \Carbon\Carbon::setTestNow();
            @unlink(storage_path('app/public/' . $savedPath));
            @unlink(public_path('storage/' . $savedPath));
        }
    }

    public function test_playout_client_auto_chains_clips_and_continuous_loop(): void
    {
        $admin = User::query()->where('email', 'admin@detikambon.com')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/playout-playlists')
            ->assertOk()
            ->assertSee('Playout Client — NUSA TV Indonesia', false)
            ->assertSee('Tambahkan ke Channel 1', false)
            ->assertSee('Rapikan & Susun Jam Otomatis', false);

        // Verify continuous loop after end of short playlist
        $playlist = \App\Models\PlayoutPlaylist::query()->create([
            'name' => 'Loop Hiburan Test',
            'broadcast_date' => '2026-12-16',
            'mode' => 'auto',
            'is_loop' => true,
            'is_active' => true,
            'status' => 'playing',
        ]);

        $c1 = \App\Models\PlayoutItem::query()->create([
            'playout_playlist_id' => $playlist->id,
            'title' => 'Lagu 1',
            'item_type' => 'program',
            'scheduled_start' => '14:00:00',
            'scheduled_end' => '14:03:00',
            'video_file' => 'playout-media/lagu-1.mp3',
            'sort_order' => 1,
        ]);

        $c2 = \App\Models\PlayoutItem::query()->create([
            'playout_playlist_id' => $playlist->id,
            'title' => 'Lagu 2',
            'item_type' => 'program',
            'scheduled_start' => '14:03:00',
            'scheduled_end' => '14:06:00',
            'video_file' => 'playout-media/lagu-2.mp3',
            'sort_order' => 2,
        ]);

        \Carbon\Carbon::setTestNow(\Carbon\Carbon::create(2026, 12, 16, 14, 7, 0, 'Asia/Jayapura'));
        try {
            $this->getJson('/api/broadcast/live-status')
                ->assertOk()
                ->assertJsonPath('current_playout_item.id', $c1->id)
                ->assertJsonPath('current_playout_item.elapsed_seconds', 60)
                ->assertJsonPath('next_playout_item.id', $c2->id);
        } finally {
            \Carbon\Carbon::setTestNow();
        }
    }

    public function test_youtube_url_handle_video_id_and_stream_key_connect_to_youtube_embed(): void
    {
        // 1. YouTube Live Stream Key (e.g. rbvv-cqxr-v02v-sc5f-azwr)
        $fromKey = \App\Models\PlayoutItem::normalizeExternalMediaInput('rbvv-cqxr-v02v-sc5f-azwr');
        $this->assertTrue($fromKey['is_stream_key']);
        $this->assertStringContainsString('https://www.youtube.com/embed/live_stream?channel=UC', $fromKey['url']);
        $this->assertSame('rbvv-cqxr-v02v-sc5f-azwr', \App\Models\BroadcastSetting::getValue('youtube_stream_key'));

        // 2. YouTube Live URL without https://
        $fromLive = \App\Models\PlayoutItem::normalizeExternalMediaInput('youtube.com/live/dQw4w9WgXcQ');
        $this->assertSame('https://www.youtube.com/watch?v=dQw4w9WgXcQ', $fromLive['url']);

        // 3. Bare 11-char YouTube Video ID
        $fromId = \App\Models\PlayoutItem::normalizeExternalMediaInput('dQw4w9WgXcQ');
        $this->assertSame('https://www.youtube.com/watch?v=dQw4w9WgXcQ', $fromId['url']);

        // 4. YouTube Studio Livestreaming URL
        $fromStudio = \App\Models\PlayoutItem::normalizeExternalMediaInput('https://studio.youtube.com/video/zmaFyQtlYq0/livestreaming');
        $this->assertSame('https://www.youtube.com/watch?v=zmaFyQtlYq0', $fromStudio['url']);

        // 5. PlayoutItem resolves stream key / live_stream embed as type 'youtube'
        $item = new \App\Models\PlayoutItem(['video_url' => $fromKey['url']]);
        $this->assertSame('youtube', $item->playable_video_type);
        $this->assertTrue($item->has_video);

        // 6. Playout API /status exposes YouTube & Facebook RTMP/RTMPS encoder config
        \App\Models\BroadcastSetting::setValue('facebook_rtmp_url', 'rtmps://live-api-s.facebook.com:443/rtmp', 'streaming');
        \App\Models\BroadcastSetting::setValue('facebook_stream_key', 'FB-123456-0-testkey', 'streaming');
        \App\Models\BroadcastSetting::setValue('facebook_push_enabled', '1', 'streaming');

        $headers = ['X-Playout-Token' => env('PLAYOUT_API_TOKEN', 'nusatv-ambon-playout-2026')];
        $this->getJson('/api/playout/status', $headers)
            ->assertOk()
            ->assertJsonPath('youtube.rtmp_url', 'rtmp://a.rtmp.youtube.com/live2')
            ->assertJsonPath('youtube.stream_key', 'rbvv-cqxr-v02v-sc5f-azwr')
            ->assertJsonPath('facebook.enabled', true)
            ->assertJsonPath('facebook.rtmp_url', 'rtmps://live-api-s.facebook.com:443/rtmp')
            ->assertJsonPath('facebook.stream_key', 'FB-123456-0-testkey');
    }

    public function test_insert_breaking_news_video_in_middle_of_playlist_recalculates_schedule(): void
    {
        $admin = User::query()->where('email', 'admin@detikambon.com')->firstOrFail();

        $playlist = \App\Models\PlayoutPlaylist::query()->create([
            'name' => 'Rundown Hiburan Live',
            'broadcast_date' => '2026-12-16',
            'mode' => 'auto',
            'is_loop' => true,
            'is_active' => true,
            'status' => 'playing',
        ]);

        $item1 = \App\Models\PlayoutItem::query()->create([
            'playout_playlist_id' => $playlist->id,
            'title' => 'Nona Ambon Tergila Gila',
            'item_type' => 'program',
            'scheduled_start' => '15:00:00',
            'scheduled_end' => '15:03:00',
            'duration_seconds' => 180,
            'video_file' => 'playout-media/lagu1.mp3',
            'sort_order' => 1,
            'status' => 'playing',
        ]);

        $item2 = \App\Models\PlayoutItem::query()->create([
            'playout_playlist_id' => $playlist->id,
            'title' => 'Nona Batu Merah',
            'item_type' => 'program',
            'scheduled_start' => '15:03:00',
            'scheduled_end' => '15:07:00',
            'duration_seconds' => 240,
            'video_file' => 'playout-media/lagu2.mp3',
            'sort_order' => 2,
            'status' => 'next',
        ]);

        $this->actingAs($admin);

        \Carbon\Carbon::setTestNow(\Carbon\Carbon::create(2026, 12, 16, 15, 2, 0, 'Asia/Jayapura'));
        try {
            \Livewire\Livewire::test(\App\Filament\Resources\PlayoutPlaylistResource\Pages\ManagePlayoutPlaylists::class)
                ->assertSee('Sisipkan Breaking / Live', false)
                ->call('insertUploadedClipAfter', $item1->id, 'playout-media/breaking-ambon.mp4', 'breaking-ambon.mp4', 120, 'BREAKING — Laporan Langsung Ambon', 'breaking', true);

            $ordered = $playlist->items()->orderBy('sort_order')->get()->values();
            $this->assertCount(3, $ordered);
            $this->assertSame('Nona Ambon Tergila Gila', $ordered[0]->title);
            $this->assertSame('BREAKING — Laporan Langsung Ambon', $ordered[1]->title);
            $this->assertSame('breaking', $ordered[1]->item_type);
            $this->assertSame('playing', $ordered[1]->status);
            $this->assertSame('15:02:00', $ordered[1]->scheduled_start);
            $this->assertSame('15:04:00', $ordered[1]->scheduled_end);
            $this->assertSame('Nona Batu Merah', $ordered[2]->title);
            $this->assertSame('15:04:00', $ordered[2]->scheduled_start);
            $this->assertSame('15:08:00', $ordered[2]->scheduled_end);

            // Verify expired item CANNOT be played manually once its scheduled time has passed
            \Carbon\Carbon::setTestNow(\Carbon\Carbon::create(2026, 12, 16, 15, 6, 0, 'Asia/Jayapura'));
            \Livewire\Livewire::test(\App\Filament\Resources\PlayoutPlaylistResource\Pages\ManagePlayoutPlaylists::class)
                ->call('playItemNow', $item1->id);

            $this->assertNotSame('playing', $item1->fresh()->status);
            $this->assertSame('playing', $item2->fresh()->status);
            $this->assertSame('AUTO', \App\Models\BroadcastSetting::getValue('playout_mode'));
        } finally {
            \Carbon\Carbon::setTestNow();
        }
    }
}
