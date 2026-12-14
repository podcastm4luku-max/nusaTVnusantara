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
        $this->get('/')
            ->assertOk()
            ->assertSee('https://www.youtube.com/@detikambon-q8l/streams', false)
            ->assertSee('DETIK NEWS', false)
            ->assertSee('DIALOG MALUKU', false);

        $this->get('/live')
            ->assertOk()
            ->assertSee('https://www.youtube.com/@detikambon-q8l/streams', false)
            ->assertSee('LIVE STREAMING DETIK AMBON', false);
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
}
