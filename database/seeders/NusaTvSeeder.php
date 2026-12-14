<?php

namespace Database\Seeders;

use App\Models\BreakingNews;
use App\Models\BroadcastLog;
use App\Models\BroadcastSchedule;
use App\Models\BroadcastSetting;
use App\Models\Category;
use App\Models\FooterSetting;
use App\Models\MediaAsset;
use App\Models\NewsArticle;
use App\Models\PageVisit;
use App\Models\PlayoutItem;
use App\Models\PlayoutPlaylist;
use App\Models\RedaksiContact;
use App\Models\TeamMember;
use App\Models\TvProgram;
use App\Models\User;
use App\Models\Video;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class NusaTvSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin & Operator Users
        User::query()->updateOrCreate(
            ['email' => 'admin@detikambon.com'],
            [
                'name' => 'Admin Redaksi NUSA TV',
                'role' => 'super_admin',
                'title' => 'Pimpinan Redaksi & Broadcast Director',
                'password' => Hash::make('nusatv2026'),
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'playout@detikambon.com'],
            [
                'name' => 'Operator MCR Ambon',
                'role' => 'operator_playout',
                'title' => 'Master Control Room Operator',
                'password' => Hash::make('playout2026'),
            ]
        );

        // 2. Broadcast & Station Settings
        $settings = [
            ['key' => 'station_name', 'value' => 'NUSA TV Indonesia', 'group' => 'station'],
            ['key' => 'station_subtitle', 'value' => 'Media Digital Detik Ambon', 'group' => 'station'],
            ['key' => 'station_tagline', 'value' => 'INFORMASI • INSPIRASI • SUARA MALUKU', 'group' => 'station'],
            ['key' => 'live_stream_url', 'value' => 'https://www.youtube.com/@detikambon-q8l/streams', 'group' => 'streaming'],
            ['key' => 'live_stream_source_label', 'value' => 'https://www.youtube.com/@detikambon.com', 'group' => 'streaming'],
            ['key' => 'live_stream_key', 'value' => 'ch1-live-2026', 'group' => 'streaming'],
            ['key' => 'live_hls_url', 'value' => 'https://stream.detikambon.com/hls/live/ch1-live-2026.m3u8', 'group' => 'streaming'],
            ['key' => 'playout_status', 'value' => 'PLAY', 'group' => 'playout'],
            ['key' => 'playout_mode', 'value' => 'AUTO', 'group' => 'playout'],
            ['key' => 'playout_loop', 'value' => '1', 'group' => 'playout'],
            ['key' => 'emergency_live', 'value' => '0', 'group' => 'playout'],
            ['key' => 'vps_srt_host', 'value' => '0.0.0.0', 'group' => 'playout'],
            ['key' => 'vps_srt_port', 'value' => '10000', 'group' => 'playout'],
            ['key' => 'vps_srt_latency_ms', 'value' => '250', 'group' => 'playout'],
            ['key' => 'vps_srt_passphrase', 'value' => 'NusaTVAmbonSRT2026', 'group' => 'playout'],
            ['key' => 'nginx_rtmp_endpoint', 'value' => 'rtmp://127.0.0.1:1935/live', 'group' => 'streaming'],
            ['key' => 'vps_last_heartbeat', 'value' => Carbon::now('Asia/Jayapura')->toIso8601String(), 'group' => 'playout'],
            ['key' => 'studio_address', 'value' => 'Jl. Sultan Hairun No. 24, Kec. Sirimau, Kota Ambon, Provinsi Maluku 97126', 'group' => 'contact'],
            ['key' => 'redaksi_email', 'value' => 'redaksi@detikambon.com', 'group' => 'contact'],
            ['key' => 'redaksi_phone', 'value' => '+62 911 384 2026', 'group' => 'contact'],
            ['key' => 'redaksi_whatsapp', 'value' => '+62 812 4700 2026', 'group' => 'contact'],
            ['key' => 'production_room_password', 'value' => 'produksi2026', 'group' => 'security'],
        ];
        foreach ($settings as $setting) {
            BroadcastSetting::query()->updateOrCreate(['key' => $setting['key']], $setting);
        }

        // 2b. Data Kontak & Studio Redaksi (Editable di Admin -> Kontak & Studio Redaksi)
        RedaksiContact::query()->updateOrCreate(
            ['id' => 1],
            [
                'section_badge' => 'Layanan Pemirsa & Redaksi',
                'page_title' => 'Kontak Redaksi NUSA TV Indonesia',
                'page_description' => 'Kirimkan informasi peristiwa, rilis pers, usulan narasumber Dialog Maluku, kerjasama penyiaran, atau masukan untuk redaksi Media Digital Detik Ambon.',
                'studio_title' => 'Studio & Kantor Redaksi',
                'studio_address' => 'Jl. Sultan Hairun No. 24, Kec. Sirimau, Kota Ambon, Provinsi Maluku 97126',
                'redaksi_email' => 'redaksi@detikambon.com',
                'redaksi_phone' => '+62 911 384 2026',
                'redaksi_whatsapp' => '+62 812 4700 2026',
                'broadcast_hours' => '24 Jam Nonstop • Waktu Indonesia Timur (WIT)',
                'crew_members' => [
                    ['name' => 'Rendy Pattinama', 'role' => 'Pimpinan Redaksi & Anchor', 'photo' => null],
                    ['name' => 'Nadya Latuconsina', 'role' => 'Produser & Moderator Dialog', 'photo' => null],
                    ['name' => 'Marvin Soumokil', 'role' => 'Host & Koordinator Liputan', 'photo' => null],
                    ['name' => 'Kevin Tahapary', 'role' => 'Kameramen & Operator MCR', 'photo' => null],
                ],
                'is_active' => true,
            ]
        );

        // 2c. Pengaturan Footer Website (Editable di Admin -> Footer Website)
        FooterSetting::query()->updateOrCreate(
            ['id' => 1],
            [
                'brand_title' => 'NUSA TV INDONESIA',
                'brand_subtitle' => 'Media Digital Detik Ambon',
                'description' => 'Portal televisi digital profesional dari Maluku untuk Indonesia. Menggabungkan siaran langsung 24 jam WIT, berita aktual Detik News, dialog publik, talkshow inspiratif, dan dokumenter budaya kepulauan Maluku.',
                'source_label' => 'https://www.youtube.com/@detikambon.com',
                'program_section_title' => 'Program Unggulan',
                'show_programs' => true,
                'nav_section_title' => 'Navigasi',
                'nav_links' => FooterSetting::defaultNavLinks(),
                'studio_section_title' => 'Studio & Redaksi Ambon',
                'studio_address' => 'Jl. Sultan Hairun No. 24, Kec. Sirimau, Kota Ambon, Provinsi Maluku 97126',
                'redaksi_email' => 'redaksi@detikambon.com',
                'redaksi_phone' => '+62 911 384 2026',
                'redaksi_whatsapp' => '+62 812 4700 2026',
                'copyright_text' => '© 2026 NUSA TV Indonesia — Media Digital Detik Ambon. Seluruh hak cipta dilindungi.',
                'tagline' => 'INFORMASI • INSPIRASI • SUARA MALUKU',
                'is_active' => true,
            ]
        );

        // 3. Categories
        $categoriesData = [
            ['name' => 'Detik News', 'slug' => 'detik-news', 'color' => '#dc2626', 'description' => 'Berita aktual Maluku, Ambon, dan nasional terkini.', 'sort_order' => 1],
            ['name' => 'Dialog Maluku', 'slug' => 'dialog-maluku', 'color' => '#2563eb', 'description' => 'Dialog publik, politik, kebijakan daerah, dan pemerintahan.', 'sort_order' => 2],
            ['name' => 'Bincang Ambon', 'slug' => 'bincang-ambon', 'color' => '#d97706', 'description' => 'Wawancara eksklusif tokoh, kreator, dan inspirasi Maluku.', 'sort_order' => 3],
            ['name' => 'Cerita Maluku', 'slug' => 'cerita-maluku', 'color' => '#059669', 'description' => 'Budaya, adat istiadat, sejarah, pariwisata, dan kisah masyarakat.', 'sort_order' => 4],
            ['name' => 'Sport Maluku', 'slug' => 'sport-maluku', 'color' => '#7c3aed', 'description' => 'Liputan olahraga, kompetisi, dan prestasi atlet daerah.', 'sort_order' => 5],
            ['name' => 'Ekonomi Daerah', 'slug' => 'ekonomi-daerah', 'color' => '#0891b2', 'description' => 'Ekonomi maritim, UMKM, investasi, dan pembangunan Maluku.', 'sort_order' => 6],
        ];
        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::query()->updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        // 4. Presenters, Reporters & Narasumber
        $teamData = [
            [
                'name' => 'Rendy Pattinama',
                'slug' => 'rendy-pattinama',
                'role' => 'News Anchor',
                'department' => 'Detik News & Berita Utama',
                'bio' => 'Presenter utama berita televisi NUSA TV Indonesia dengan pengalaman 12 tahun di jurnalisme penyiaran Maluku dan kawasan Indonesia Timur.',
                'is_featured' => true,
            ],
            [
                'name' => 'Nadya Latuconsina',
                'slug' => 'nadya-latuconsina',
                'role' => 'Host & Moderator',
                'department' => 'Dialog Maluku & Dialog Publik',
                'bio' => 'Moderator program dialog publik dan politik daerah yang dikenal tajam, berimbang, dan solutif.',
                'is_featured' => true,
            ],
            [
                'name' => 'Marvin Soumokil',
                'slug' => 'marvin-soumokil',
                'role' => 'Presenter Talkshow',
                'department' => 'Bincang Ambon',
                'bio' => 'Pembawa acara Bincang Ambon yang menghadirkan tokoh masyarakat, seniman musik Ambon, dan penggerak ekonomi kreatif.',
                'is_featured' => true,
            ],
            [
                'name' => 'Siti Rahmawati Ohorella',
                'slug' => 'siti-rahmawati-ohorella',
                'role' => 'Produser Dokumenter',
                'department' => 'Cerita Maluku & Jelajah Wisata',
                'bio' => 'Jurnalis dokumenter yang mendokumentasikan adat Sasi, sejarah rempah, dan pesona negeri-negeri di kepulauan Maluku.',
                'is_featured' => true,
            ],
            [
                'name' => 'Kevin Tahapary',
                'slug' => 'kevin-tahapary',
                'role' => 'Sport Presenter & Reporter',
                'department' => 'Sport Maluku',
                'bio' => 'Reporter olahraga lapangan dan presenter Sport Maluku yang meliput sepak bola, tinju, hingga atletik Maluku.',
                'is_featured' => true,
            ],
            [
                'name' => 'Dr. Hendrik Wattimena',
                'slug' => 'dr-hendrik-wattimena',
                'role' => 'Narasumber Tetap',
                'department' => 'Ekonomi & Kebijakan Publik',
                'bio' => 'Akademisi dan analis ekonomi kepulauan Maluku yang rutin menjadi narasumber pada program Dialog Publik dan Ekonomi Daerah.',
                'is_featured' => false,
            ],
        ];
        $team = [];
        foreach ($teamData as $member) {
            $team[$member['slug']] = TeamMember::query()->updateOrCreate(['slug' => $member['slug']], $member);
        }

        // 5. Program-program NUSA TV Indonesia (Media Digital Detik Ambon)
        $programsData = [
            [
                'name' => 'DETIK NEWS',
                'slug' => 'detik-news',
                'tagline' => 'Berita aktual Maluku dan nasional.',
                'description' => 'Program berita utama NUSA TV Indonesia yang menyajikan informasi aktual, politik, pemerintahan, kriminal, dan peristiwa strategis dari Ambon, Maluku, hingga nasional dalam tiga edisi harian: Pagi, Siang, dan Petang.',
                'thumbnail' => '/images/tv/program-detik-news.jpg',
                'schedule_label' => '06.00 • 12.00 • 18.00 WIT',
                'category' => 'Berita',
                'host_id' => $team['rendy-pattinama']->id,
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'DIALOG MALUKU',
                'slug' => 'dialog-maluku',
                'tagline' => 'Dialog publik, politik, dan pemerintahan.',
                'description' => 'Forum diskusi mendalam bersama pejabat pemerintah daerah, akademisi, DPRD, dan tokoh masyarakat membahas arah pembangunan, pelayanan publik, serta kebijakan strategis Maluku.',
                'thumbnail' => '/images/tv/program-dialog-maluku.jpg',
                'schedule_label' => 'Setiap Hari • 10.00 WIT',
                'category' => 'Dialog',
                'host_id' => $team['nadya-latuconsina']->id,
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'BINCANG AMBON',
                'slug' => 'bincang-ambon',
                'tagline' => 'Wawancara tokoh dan inspirasi.',
                'description' => 'Talkshow hangat penuh inspirasi yang mengupas kisah sukses putra-putri Maluku, musisi Ambon City of Music, pegiat sosial, serta inovator muda dari tanah raja-raja.',
                'thumbnail' => '/images/tv/program-bincang-ambon.jpg',
                'schedule_label' => 'Setiap Hari • 14.00 WIT',
                'category' => 'Talkshow',
                'host_id' => $team['marvin-soumokil']->id,
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'CERITA MALUKU',
                'slug' => 'cerita-maluku',
                'tagline' => 'Budaya, pariwisata, dan kisah masyarakat.',
                'description' => 'Dokumenter dan feature televisi tentang kekayaan budaya pela gandong, tradisi Sasi, sejarah rempah Nusantara, destinasi bahari, dan denyut kehidupan negeri-negeri di Maluku.',
                'thumbnail' => '/images/tv/program-cerita-maluku.jpg',
                'schedule_label' => 'Setiap Hari • 08.00 WIT',
                'category' => 'Dokumenter',
                'host_id' => $team['siti-rahmawati-ohorella']->id,
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'SPORT MALUKU',
                'slug' => 'sport-maluku',
                'tagline' => 'Olahraga dan prestasi daerah.',
                'description' => 'Sorotan lengkap dunia olahraga Maluku dan nasional: sepak bola liga daerah, pembinaan atlet muda, dayung tradisional manggurebe, tinju, dan laporan pertandingan terkini.',
                'thumbnail' => '/images/tv/program-sport-ekonomi.jpg',
                'schedule_label' => 'Setiap Hari • 16.00 WIT',
                'category' => 'Olahraga',
                'host_id' => $team['kevin-tahapary']->id,
                'is_featured' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'EKONOMI DAERAH',
                'slug' => 'ekonomi-daerah',
                'tagline' => 'Ekonomi, UMKM, dan pembangunan.',
                'description' => 'Mengulas geliat UMKM Ambon, sektor perikanan dan kelautan, komoditas pala dan cengkih, infrastruktur pelabuhan, serta peluang investasi di kawasan timur Indonesia.',
                'thumbnail' => '/images/tv/program-sport-ekonomi.jpg',
                'schedule_label' => 'Setiap Hari • 15.00 WIT',
                'category' => 'Ekonomi',
                'host_id' => $team['nadya-latuconsina']->id,
                'is_featured' => true,
                'sort_order' => 6,
            ],
            [
                'name' => 'DIALOG PUBLIK',
                'slug' => 'dialog-publik',
                'tagline' => 'Diskusi prime time isu strategis daerah dan nasional.',
                'description' => 'Program diskusi utama prime time pukul 20.00 WIT yang menghadirkan pemangku kebijakan, pakar, dan suara warga secara interaktif langsung dari studio NUSA TV Indonesia.',
                'thumbnail' => '/images/tv/studio-hero.jpg',
                'schedule_label' => 'Prime Time • 20.00 WIT',
                'category' => 'Dialog',
                'host_id' => $team['nadya-latuconsina']->id,
                'is_featured' => true,
                'sort_order' => 7,
            ],
            [
                'name' => 'HIBURAN',
                'slug' => 'hiburan',
                'tagline' => 'Musik, seni, komedi, dan hiburan kreatif Maluku.',
                'description' => 'Program hiburan unggulan NUSA TV Indonesia yang menghadirkan sajian musik Ambon City of Music, pentas seni daerah, komedi segar, hingga hiburan keluarga khas kepulauan Maluku.',
                'thumbnail' => '/images/tv/program-bincang-ambon.jpg',
                'schedule_label' => 'Setiap Minggu • 17.00 WIT',
                'category' => 'Hiburan',
                'host_id' => $team['marvin-soumokil']->id,
                'is_featured' => true,
                'sort_order' => 8,
            ],
            [
                'name' => 'Ruang Produksi NusaTV Detik Ambon',
                'slug' => 'ruang-produksi',
                'tagline' => 'Studio kreatif digital, produksi siaran, dan karya dokumenter Maluku.',
                'description' => 'Ruang Produksi NusaTV Detik Ambon merupakan wadah kreatif produksi konten televisi digital, mulai dari agen AI, gambar AI, video AI, audio, musik, avatar, kanvas, studio drama, hingga studio pemasaran.',
                'thumbnail' => '/images/tv/studio-hero.jpg',
                'schedule_label' => 'Produksi Studio • NUSA TV',
                'category' => 'Produksi',
                'host_id' => $team['siti-rahmawati-ohorella']->id,
                'is_featured' => true,
                'sort_order' => 9,
            ],
        ];
        $programs = [];
        foreach ($programsData as $prog) {
            $programs[$prog['slug']] = TvProgram::query()->updateOrCreate(['slug' => $prog['slug']], $prog);
        }

        // 6. Jadwal Siaran 24 Jam (Senin - Minggu Reguler, Waktu Indonesia Timur / WIT)
        BroadcastSchedule::query()->delete();

        $regularSlots = [
            ['05:00:00', '06:00:00', 'Maluku Pagi', 'detik-news', 'Sapaan pagi, prakiraan cuaca maritim BMKG Maluku, dan tajuk utama hari ini.'],
            ['06:00:00', '07:00:00', 'Detik News Pagi', 'detik-news', 'Edisi berita pagi aktual dari Ambon, seluruh kabupaten/kota Maluku, dan nasional.'],
            ['07:00:00', '08:00:00', 'Kabar Nusantara', 'detik-news', 'Rangkuman perkembangan informasi nasional dan kawasan Indonesia Timur.'],
            ['08:00:00', '09:00:00', 'Cerita Maluku', 'cerita-maluku', 'Budaya, adat istiadat, sejarah, dan potensi negeri-negeri di Maluku.'],
            ['09:00:00', '10:00:00', 'Inspirasi Pagi', 'bincang-ambon', 'Kisah inspiratif pendidikan, kesehatan keluarga, dan komunitas lokal.'],
            ['10:00:00', '11:00:00', 'Dialog Maluku', 'dialog-maluku', 'Diskusi bersama pejabat, akademisi, tokoh masyarakat, dan narasumber.'],
            ['11:00:00', '12:00:00', 'Berita Terkini', 'detik-news', 'Laporan langsung reporter lapangan dan update peristiwa tengah hari.'],
            ['12:00:00', '13:00:00', 'Detik News Siang', 'detik-news', 'Buletin berita siang lengkap bersama anchor studio NUSA TV Indonesia.'],
            ['13:00:00', '14:00:00', 'Jelajah Wisata Maluku', 'cerita-maluku', 'Eksplorasi keindahan pantai, pulau rempah, kuliner khas, dan ekowisata.'],
            ['14:00:00', '15:00:00', 'Bincang Ambon', 'bincang-ambon', 'Wawancara eksklusif tokoh, seniman, musisi, dan figur inspiratif Maluku.'],
            ['15:00:00', '16:00:00', 'UMKM dan Ekonomi', 'ekonomi-daerah', 'Sorotan pelaku UMKM, perikanan tangkap, ekspor rempah, dan ekonomi daerah.'],
            ['16:00:00', '17:00:00', 'Sport Maluku', 'sport-maluku', 'Berita olahraga, liga daerah, dan profil atlet berprestasi asal Maluku.'],
            ['17:00:00', '18:00:00', 'Cerita Negeri', 'cerita-maluku', 'Potret kehidupan masyarakat pesisir dan kearifan lokal di bumi Maluku.'],
            ['18:00:00', '19:00:00', 'Detik News Petang', 'detik-news', 'Liputan mendalam peristiwa penting sepanjang hari di Maluku dan nasional.'],
            ['19:00:00', '20:00:00', 'Berita Utama', 'detik-news', 'Program berita unggulan prime time dengan analisis laporan khusus redaksi.'],
            ['20:00:00', '21:00:00', 'Dialog Publik', 'dialog-publik', 'Program diskusi utama dengan isu-isu strategis daerah dan nasional.'],
            ['21:00:00', '22:00:00', 'Mimbar Inspirasi', 'bincang-ambon', 'Refleksi kebangsaan, toleransi pela gandong, dan nilai-nilai kemanusiaan.'],
            ['22:00:00', '23:00:00', 'Maluku Hari Ini', 'detik-news', 'Rangkuman berita komprehensif penutup hari dari seluruh Maluku.'],
            ['23:00:00', '00:00:00', 'Kilas Berita', 'detik-news', 'Sorotan ringkas perkembangan berita malam dan agenda esok hari.'],
            ['00:00:00', '05:00:00', 'Siaran Ulang / Dokumenter', 'cerita-maluku', 'Tayangan ulang program unggulan dan dokumenter pilihan NUSA TV Indonesia 24 jam.'],
        ];

        foreach ($regularSlots as [$start, $end, $name, $progSlug, $notes]) {
            BroadcastSchedule::query()->create([
                'tv_program_id' => $programs[$progSlug]->id ?? null,
                'program_name' => $name,
                'day_of_week' => 'daily',
                'start_time' => $start,
                'end_time' => $end,
                'is_special' => false,
                'notes' => $notes,
                'is_active' => true,
            ]);
        }

        // Pembagian Program Khusus Berdasarkan Hari
        $specialByDay = [
            ['monday', '20:00:00', '21:00:00', 'Dialog Pemerintahan', 'dialog-publik', 'Edisi Khusus Senin — Evaluasi kinerja pelayanan publik & tata kelola daerah'],
            ['tuesday', '15:00:00', '16:00:00', 'Ekonomi dan UMKM', 'ekonomi-daerah', 'Edisi Khusus Selasa — Hilirisasi perikanan, pala, cengkih & penguatan UMKM'],
            ['wednesday', '20:00:00', '21:00:00', 'Pendidikan dan Kebudayaan', 'cerita-maluku', 'Edisi Khusus Rabu — Inovasi kampus, sekolah kepulauan & pelestarian seni'],
            ['thursday', '20:00:00', '21:00:00', 'Hukum dan Politik', 'dialog-maluku', 'Edisi Khusus Kamis — Bedah regulasi, supremasi hukum & dinamika politik'],
            ['friday', '21:00:00', '22:00:00', 'Mimbar Inspirasi', 'bincang-ambon', 'Edisi Khusus Jumat — Pesan kedamaian, persaudaraan & harmoni sosial Maluku'],
            ['saturday', '13:00:00', '14:00:00', 'Jelajah Wisata Maluku', 'cerita-maluku', 'Edisi Khusus Sabtu — Destinasi Banda Neira, Ora Beach, Kei & Teluk Ambon'],
            ['sunday', '17:00:00', '18:00:00', 'Hiburan dan Cerita Negeri', 'cerita-maluku', 'Edisi Khusus Minggu — Ambon City of Music & kisah inspiratif negeri-negeri'],
        ];

        foreach ($specialByDay as [$day, $start, $end, $name, $progSlug, $episode]) {
            BroadcastSchedule::query()->create([
                'tv_program_id' => $programs[$progSlug]->id ?? null,
                'program_name' => $name,
                'day_of_week' => $day,
                'start_time' => $start,
                'end_time' => $end,
                'is_special' => true,
                'episode_title' => $episode,
                'notes' => $episode,
                'is_active' => true,
            ]);
        }

        // 7. Breaking News Ticker
        BreakingNews::query()->delete();
        $breakingItems = [
            ['label' => 'LIVE ON AIR', 'content' => 'Saksikan Siaran Langsung NUSA TV Indonesia – Media Digital Detik Ambon 24 Jam melalui live.detikambon.com', 'link_url' => '/live', 'priority' => 100],
            ['label' => 'BREAKING NEWS', 'content' => 'Pemprov Maluku percepat digitalisasi layanan pelabuhan logistik & konektivitas tol laut antar-pulau di Teluk Ambon.', 'link_url' => '/berita', 'priority' => 90],
            ['label' => 'DIALOG PUBLIK', 'content' => 'Malam ini pukul 20.00 WIT: Dialog Publik membahas arah strategis pembangunan ekonomi maritim dan UMKM Maluku 2026.', 'link_url' => '/jadwal-siaran', 'priority' => 80],
            ['label' => 'CERITA MALUKU', 'content' => 'Dokumenter spesial pelestarian tradisi Sasi Lompa di Haruku dan pesona bahari Banda Neira tayang pukul 08.00 WIT.', 'link_url' => '/program/cerita-maluku', 'priority' => 70],
            ['label' => 'SPORT MALUKU', 'content' => 'Tim sepak bola usia muda Ambon siapkan pemusatan latihan menghadapi turnamen regional Indonesia Timur.', 'link_url' => '/program/sport-maluku', 'priority' => 60],
        ];
        foreach ($breakingItems as $item) {
            BreakingNews::query()->create(array_merge($item, ['is_active' => true]));
        }

        // 8. Berita Detik News & Editorial Articles
        $articles = [
            [
                'category_slug' => 'detik-news',
                'program_slug' => 'detik-news',
                'author_slug' => 'rendy-pattinama',
                'title' => 'NUSA TV Indonesia Resmi Hadirkan Siaran Digital 24 Jam Terhubung Langsung dengan Live DetikAmbon',
                'slug' => 'nusa-tv-indonesia-hadirkan-siaran-digital-24-jam-detik-ambon',
                'excerpt' => 'Portal televisi digital NUSA TV Indonesia – Media Digital Detik Ambon kini mengudara 24 jam penuh dengan sistem Auto Playout profesional, menghadirkan berita, dialog publik, dan dokumenter Maluku.',
                'content' => "<p><strong>AMBON</strong> — Media Digital Detik Ambon resmi meluncurkan portal televisi digital profesional <strong>NUSA TV Indonesia</strong> yang menyiarkan program informasi, inspirasi, dan suara masyarakat Maluku selama 24 jam penuh dalam zona Waktu Indonesia Timur (WIT).</p><p>Mengusung konsep gabungan stasiun televisi nasional dan platform streaming digital modern, NUSA TV Indonesia menghadirkan integrasi langsung ke server siaran <code>live.detikambon.com</code> dengan dukungan mesin Auto Playout otomatis berbasis SRT dan Nginx RTMP.</p><p>Beragam program unggulan telah disiapkan setiap hari, mulai dari <em>Detik News</em> tiga edisi (06.00, 12.00, dan 18.00 WIT), <em>Dialog Maluku</em>, <em>Bincang Ambon</em>, <em>Cerita Maluku</em>, <em>Sport Maluku</em>, <em>Ekonomi Daerah</em>, hingga <em>Dialog Publik</em> prime time pukul 20.00 WIT.</p><p>Kehadiran stasiun televisi digital ini diharapkan memperkuat ekosistem informasi lokal yang akurat, independen, dan menjangkau diaspora Maluku di seluruh Indonesia maupun mancanegara.</p>",
                'featured_image' => '/images/tv/studio-hero.jpg',
                'image_caption' => 'Studio siaran utama NUSA TV Indonesia – Media Digital Detik Ambon.',
                'is_headline' => true,
                'is_breaking' => true,
                'views' => 4820,
                'hours_ago' => 1,
            ],
            [
                'category_slug' => 'dialog-maluku',
                'program_slug' => 'dialog-maluku',
                'author_slug' => 'nadya-latuconsina',
                'title' => 'Dialog Maluku Bahas Penguatan Konektivitas Transportasi Laut dan Logistik Kepulauan',
                'slug' => 'dialog-maluku-penguatan-konektivitas-transportasi-laut-kepulauan',
                'excerpt' => 'Para pemangku kepentingan di Ambon menyoroti pentingnya integrasi jadwal kapal perintis, pelabuhan rakyat, dan cold storage untuk menekan disparitas harga di pulau-pulau Maluku.',
                'content' => "<p><strong>AMBON</strong> — Program <em>Dialog Maluku</em> edisi hari ini mengangkat tema krusial mengenai konektivitas transportasi laut dan efisiensi rantai pasok logistik bagi 11 kabupaten/kota di Provinsi Maluku.</p><p>Narasumber dari kalangan akademisi Universitas Pattimura, perwakilan asosiasi pelayaran rakyat, dan dinas terkait sepakat bahwa penguatan simpul pelabuhan pengumpan serta pemanfaatan sistem informasi pelayaran real-time menjadi kunci pertumbuhan ekonomi wilayah kepulauan.</p><p>Penonton juga berpartisipasi aktif melalui saluran interaktif redaksi NUSA TV Indonesia menyampaikan aspirasi terkait distribusi hasil perikanan dan perkebunan dari Maluku Tengah, Seram, hingga Kepulauan Tanimbar.</p>",
                'featured_image' => '/images/tv/program-dialog-maluku.jpg',
                'image_caption' => 'Suasana diskusi panel Dialog Maluku di Studio NUSA TV Indonesia.',
                'is_headline' => true,
                'is_breaking' => false,
                'views' => 3140,
                'hours_ago' => 3,
            ],
            [
                'category_slug' => 'cerita-maluku',
                'program_slug' => 'cerita-maluku',
                'author_slug' => 'siti-rahmawati-ohorella',
                'title' => 'Menjaga Warisan Sasi Lompa dan Pesona Teluk Ambon dari Generasi ke Generasi',
                'slug' => 'menjaga-warisan-sasi-lompa-dan-pesona-teluk-ambon',
                'excerpt' => 'Kearifan lokal masyarakat adat Maluku dalam menjaga kelestarian laut melalui hukum adat Sasi kembali menjadi sorotan dokumenter khusus Cerita Maluku.',
                'content' => "<p><strong>HARUKU & AMBON</strong> — Di tengah tantangan perubahan iklim global, masyarakat adat di Pulau Haruku dan pesisir Maluku membuktikan bahwa tradisi <em>Sasi</em> tetap relevan sebagai model konservasi bahari berkelanjutan.</p><p>Tim dokumenter <em>Cerita Maluku</em> merekam langsung rangkaian prosesi adat yang memadukan nilai spiritual, disiplin sosial, dan ekologi perairan. Melalui penayangan di NUSA TV Indonesia, kekayaan budaya Maluku ini diperkenalkan lebih luas kepada generasi muda Nusantara.</p>",
                'featured_image' => '/images/tv/program-cerita-maluku.jpg',
                'image_caption' => 'Panorama Teluk Ambon dan Jembatan Merah Putih saat senja.',
                'is_headline' => false,
                'is_breaking' => false,
                'views' => 2790,
                'hours_ago' => 5,
            ],
            [
                'category_slug' => 'ekonomi-daerah',
                'program_slug' => 'ekonomi-daerah',
                'author_slug' => 'dr-hendrik-wattimena',
                'title' => 'UMKM Olahan Pala, Kenari, dan Ikan Asar Ambon Tembus Pasar Ekspor Digital',
                'slug' => 'umkm-olahan-pala-kenari-ikan-asar-ambon-pasar-ekspor',
                'excerpt' => 'Pelaku usaha mikro kecil dan menengah di Kota Ambon memanfaatkan standardisasi kemasan dan pemasaran digital untuk memperluas pasar rempah serta kuliner khas Maluku.',
                'content' => "<p><strong>AMBON</strong> — Sektor ekonomi kreatif berbasis komoditas unggulan Maluku menunjukkan tren peningkatan signifikan sepanjang tahun ini. Produk turunan pala, minyak kayu putih, kue kenari, dan ikan asar kemasan vakum kini mulai merambah pasar nasional hingga mancanegara.</p><p>Dalam liputan khusus <em>Ekonomi Daerah</em>, para pelaku UMKM menyoroti pentingnya pendampingan sertifikasi halal, akses pembiayaan produktif, serta promosi visual melalui media televisi digital lokal.</p>",
                'featured_image' => '/images/tv/program-sport-ekonomi.jpg',
                'image_caption' => 'Aktivitas pelabuhan dan pusat pertumbuhan ekonomi pesisir Kota Ambon.',
                'is_headline' => false,
                'is_breaking' => false,
                'views' => 2215,
                'hours_ago' => 7,
            ],
            [
                'category_slug' => 'bincang-ambon',
                'program_slug' => 'bincang-ambon',
                'author_slug' => 'marvin-soumokil',
                'title' => 'Bincang Ambon: Kolaborasi Musisi Muda Perkuat Identitas Ambon City of Music UNESCO',
                'slug' => 'bincang-ambon-kolaborasi-musisi-muda-ambon-city-of-music',
                'excerpt' => 'Komunitas musisi dan produser audio di Ambon menginisiasi ruang rekaman kolektif dan panggung siaran live untuk melahirkan talenta vokal baru Maluku.',
                'content' => "<p><strong>AMBON</strong> — Predikat <em>Ambon City of Music</em> dari UNESCO terus dihidupkan oleh generasi muda melalui kolaborasi lintas genre yang memadukan instrumen tradisional tifa dan totobuang dengan aransemen modern.</p><p>Dalam episode terbaru <em>Bincang Ambon</em>, para pegiat musik menekankan pentingnya ruang tayang reguler di televisi digital agar karya musisi lokal memiliki etalase profesional yang menjangkau audiens nasional.</p>",
                'featured_image' => '/images/tv/program-bincang-ambon.jpg',
                'image_caption' => 'Set studio talkshow Bincang Ambon NUSA TV Indonesia.',
                'is_headline' => false,
                'is_breaking' => false,
                'views' => 1960,
                'hours_ago' => 10,
            ],
            [
                'category_slug' => 'sport-maluku',
                'program_slug' => 'sport-maluku',
                'author_slug' => 'kevin-tahapary',
                'title' => 'Sport Maluku: Regenerasi Atlet Sepak Bola dan Tinju Maluku Siap Bersaing di Level Nasional',
                'slug' => 'sport-maluku-regenerasi-atlet-sepak-bola-tinju-maluku',
                'excerpt' => 'Kompetisi usia dini dan pembinaan sasana tinju di Ambon serta Maluku Tengah kembali melahirkan bibit unggul yang siap membela daerah di kejuaraan nasional.',
                'content' => "<p><strong>AMBON</strong> — Maluku sejak lama dikenal sebagai lumbung atlet berbakat nasional, khususnya di cabang sepak bola, tinju, dan atletik. Memasuki musim kompetisi terbaru, sejumlah akademi sepak bola muda dan sasana tinju di Kota Ambon mengintensifkan program pembinaan terstruktur.</p><p>Saksikan liputan eksklusif sesi latihan, wawancara pelatih, dan jadwal pertandingan lengkapnya hanya di <em>Sport Maluku</em> pukul 16.00 WIT.</p>",
                'featured_image' => '/images/tv/program-sport-ekonomi.jpg',
                'image_caption' => 'Stadion dan atmosfer olahraga senja di kawasan pesisir Indonesia Timur.',
                'is_headline' => false,
                'is_breaking' => false,
                'views' => 1845,
                'hours_ago' => 14,
            ],
            [
                'category_slug' => 'detik-news',
                'program_slug' => 'detik-news',
                'author_slug' => 'rendy-pattinama',
                'title' => 'Detik News Petang: Update Cuaca Maritim BMKG dan Kesiapan Pelayaran Antar-Pulau Maluku',
                'slug' => 'detik-news-petang-cuaca-maritim-bmkg-pelayaran-maluku',
                'excerpt' => 'BMKG Stasiun Meteorologi Maritim Ambon merilis imbauan keselamatan pelayaran untuk perairan Laut Banda, Laut Seram, dan perairan selatan Maluku.',
                'content' => "<p><strong>AMBON</strong> — Stasiun Meteorologi Maritim Ambon mengimbau operator kapal penumpang, nelayan tradisional, dan kapal logistik agar rutin memantau pembaruan tinggi gelombang serta arah angin sebelum berlayar melintasi perairan Laut Banda dan Laut Seram.</p><p>NUSA TV Indonesia menayangkan pembaruan informasi cuaca maritim setiap hari pada segmen <em>Maluku Pagi</em> dan <em>Detik News Petang</em>.</p>",
                'featured_image' => '/images/tv/program-detik-news.jpg',
                'image_caption' => 'Meja redaksi berita Detik News NUSA TV Indonesia.',
                'is_headline' => false,
                'is_breaking' => false,
                'views' => 1620,
                'hours_ago' => 18,
            ],
        ];

        foreach ($articles as $art) {
            NewsArticle::query()->updateOrCreate(
                ['slug' => $art['slug']],
                [
                    'category_id' => $categories[$art['category_slug']]->id,
                    'tv_program_id' => $programs[$art['program_slug']]->id,
                    'author_id' => $team[$art['author_slug']]->id,
                    'title' => $art['title'],
                    'excerpt' => $art['excerpt'],
                    'content' => $art['content'],
                    'featured_image' => $art['featured_image'],
                    'image_caption' => $art['image_caption'],
                    'is_headline' => $art['is_headline'],
                    'is_breaking' => $art['is_breaking'],
                    'status' => 'published',
                    'views' => 0,
                    'published_at' => Carbon::now('Asia/Jayapura')->subHours($art['hours_ago']),
                ]
            );
        }

        // 9. Video Tayangan Ulang (VOD)
        $videosData = [
            [
                'title' => 'DETIK NEWS PAGI — Laporan Utama Pembangunan Infrastruktur & Maritim Maluku',
                'slug' => 'detik-news-pagi-laporan-utama-maluku',
                'program_slug' => 'detik-news',
                'category_slug' => 'detik-news',
                'description' => 'Tayangan ulang buletin berita pagi NUSA TV Indonesia bersama Rendy Pattinama merangkum berita terhangat Kota Ambon, kabupaten/kota se-Maluku, dan nasional.',
                'thumbnail' => '/images/tv/program-detik-news.jpg',
                'video_url' => 'https://live.detikambon.com/',
                'duration_label' => '54:12',
                'is_featured' => true,
                'views' => 3420,
            ],
            [
                'title' => 'DIALOG PUBLIK — Menata Masa Depan Ekonomi Biru dan Pelabuhan Perikanan Maluku',
                'slug' => 'dialog-publik-ekonomi-biru-pelabuhan-maluku',
                'program_slug' => 'dialog-publik',
                'category_slug' => 'dialog-maluku',
                'description' => 'Diskusi interaktif prime time bersama pakar kelautan, pelaku usaha perikanan, dan perwakilan pemerintah daerah membahas akselerasi ekonomi biru Maluku.',
                'thumbnail' => '/images/tv/program-dialog-maluku.jpg',
                'video_url' => 'https://live.detikambon.com/',
                'duration_label' => '58:40',
                'is_featured' => true,
                'views' => 2890,
            ],
            [
                'title' => 'CERITA MALUKU — Jembatan Merah Putih, Teluk Ambon & Jejak Rempah Nusantara',
                'slug' => 'cerita-maluku-teluk-ambon-jejak-rempah',
                'program_slug' => 'cerita-maluku',
                'category_slug' => 'cerita-maluku',
                'description' => 'Dokumenter visual sinematik menelusuri sejarah jalur rempah, budaya pela gandong, dan lanskap menakjubkan Kepulauan Maluku.',
                'thumbnail' => '/images/tv/program-cerita-maluku.jpg',
                'video_url' => 'https://live.detikambon.com/',
                'duration_label' => '42:18',
                'is_featured' => true,
                'views' => 4150,
            ],
            [
                'title' => 'BINCANG AMBON — Suara dari Timur: Musik, Kreativitas & Energi Anak Muda Maluku',
                'slug' => 'bincang-ambon-musik-kreativitas-anak-muda',
                'program_slug' => 'bincang-ambon',
                'category_slug' => 'bincang-ambon',
                'description' => 'Obrolan santai penuh makna bersama musisi, produser konten, dan wirausaha muda kreatif Kota Ambon.',
                'thumbnail' => '/images/tv/program-bincang-ambon.jpg',
                'video_url' => 'https://live.detikambon.com/',
                'duration_label' => '46:05',
                'is_featured' => true,
                'views' => 2310,
            ],
            [
                'title' => 'SPORT MALUKU — Sorotan Liga Daerah & Profil Bintang Muda Sepak Bola Ambon',
                'slug' => 'sport-maluku-sorotan-liga-daerah-ambon',
                'program_slug' => 'sport-maluku',
                'category_slug' => 'sport-maluku',
                'description' => 'Rangkuman pertandingan terbaik pekan ini dan wawancara eksklusif bersama pelatih serta atlet berprestasi Maluku.',
                'thumbnail' => '/images/tv/program-sport-ekonomi.jpg',
                'video_url' => 'https://live.detikambon.com/',
                'duration_label' => '31:50',
                'is_featured' => false,
                'views' => 1760,
            ],
            [
                'title' => 'EKONOMI DAERAH — Geliat UMKM Rempah & Hilirisasi Produk Perikanan Ambon',
                'slug' => 'ekonomi-daerah-geliat-umkm-rempah-ambon',
                'program_slug' => 'ekonomi-daerah',
                'category_slug' => 'ekonomi-daerah',
                'description' => 'Laporan mendalam mengenai strategi naik kelas pelaku UMKM lokal menuju pasar nasional dan ekspor.',
                'thumbnail' => '/images/tv/studio-hero.jpg',
                'video_url' => 'https://live.detikambon.com/',
                'duration_label' => '38:22',
                'is_featured' => false,
                'views' => 1540,
            ],
        ];

        foreach ($videosData as $index => $vid) {
            Video::query()->updateOrCreate(
                ['slug' => $vid['slug']],
                [
                    'tv_program_id' => $programs[$vid['program_slug']]->id,
                    'category_id' => $categories[$vid['category_slug']]->id,
                    'title' => $vid['title'],
                    'description' => $vid['description'],
                    'thumbnail' => $vid['thumbnail'],
                    'video_url' => $vid['video_url'],
                    'duration_label' => $vid['duration_label'],
                    'is_featured' => $vid['is_featured'],
                    'status' => 'published',
                    'views' => 0,
                    'published_at' => Carbon::now('Asia/Jayapura')->subDays($index),
                ]
            );
        }

        // 10. Auto Playout Media Library & Active 24H Playlist
        MediaAsset::query()->delete();
        $assetsData = [
            ['Bumper Station ID — NUSA TV Indonesia', 'bumper', '/opt/detik-ambon-playout/media/bumper-nusa-tv.mp4', 15, 'detik-news'],
            ['Maluku Pagi — Master Siaran', 'program', '/opt/detik-ambon-playout/media/maluku-pagi.mp4', 3600, 'detik-news'],
            ['Detik News Pagi — Buletin Utama', 'news', '/opt/detik-ambon-playout/media/detik-news-pagi.mp4', 3600, 'detik-news'],
            ['Kabar Nusantara — Kompilasi Nasional', 'news', '/opt/detik-ambon-playout/media/kabar-nusantara.mp4', 3600, 'detik-news'],
            ['Cerita Maluku — Dokumenter Sasi & Teluk Ambon', 'documentary', '/opt/detik-ambon-playout/media/cerita-maluku.mp4', 3600, 'cerita-maluku'],
            ['Inspirasi Pagi — Episode Spesial', 'program', '/opt/detik-ambon-playout/media/inspirasi-pagi.mp4', 3600, 'bincang-ambon'],
            ['Dialog Maluku — Panel Pemerintahan', 'dialog', '/opt/detik-ambon-playout/media/dialog-maluku.mp4', 3600, 'dialog-maluku'],
            ['Commercial Break — Spot Promosi UMKM Maluku', 'commercial', '/opt/detik-ambon-playout/media/iklan-umkm-maluku.mp4', 60, 'ekonomi-daerah'],
            ['Bincang Ambon — Talkshow Tokoh', 'dialog', '/opt/detik-ambon-playout/media/bincang-ambon.mp4', 3600, 'bincang-ambon'],
            ['Sport Maluku — Highlight Pertandingan', 'program', '/opt/detik-ambon-playout/media/sport-maluku.mp4', 3600, 'sport-maluku'],
            ['Dialog Publik — Prime Time 20.00 WIT', 'dialog', '/opt/detik-ambon-playout/media/dialog-publik.mp4', 3600, 'dialog-publik'],
            ['Dokumenter Malam & Siaran Ulang Loop 24 Jam', 'documentary', '/opt/detik-ambon-playout/media/dokumenter-malam.mp4', 18000, 'cerita-maluku'],
        ];

        $mediaAssets = [];
        foreach ($assetsData as [$title, $type, $vpsPath, $duration, $progSlug]) {
            $mediaAssets[$title] = MediaAsset::query()->create([
                'title' => $title,
                'asset_type' => $type,
                'vps_path' => $vpsPath,
                'duration_seconds' => $duration,
                'resolution' => '1920x1080',
                'bitrate_kbps' => 4000,
                'tv_program_id' => $programs[$progSlug]->id ?? null,
                'status' => 'ready',
            ]);
        }

        PlayoutPlaylist::query()->delete();
        $playlist = PlayoutPlaylist::query()->create([
            'name' => 'Rundown Otomatis 24 Jam — NUSA TV Indonesia (WIT)',
            'broadcast_date' => Carbon::now('Asia/Jayapura')->toDateString(),
            'mode' => 'auto',
            'is_loop' => true,
            'is_active' => true,
            'status' => 'playing',
            'notes' => 'Terhubung ke VPS Auto Playout Engine (SRT Listener :10000) -> vMix Studio Windows -> Nginx RTMP -> live.detikambon.com',
        ]);

        $nowWit = Carbon::now('Asia/Jayapura');
        $curHour = $nowWit->hour;
        $curBm = ($curHour < 5 ? $curHour + 24 : $curHour) * 60 + $nowWit->minute;

        $assetLookup = [
            'Maluku Pagi' => 'Maluku Pagi — Master Siaran',
            'Detik News Pagi' => 'Detik News Pagi — Buletin Utama',
            'Kabar Nusantara' => 'Kabar Nusantara — Kompilasi Nasional',
            'Cerita Maluku' => 'Cerita Maluku — Dokumenter Sasi & Teluk Ambon',
            'Inspirasi Pagi' => 'Inspirasi Pagi — Episode Spesial',
            'Dialog Maluku' => 'Dialog Maluku — Panel Pemerintahan',
            'Bincang Ambon' => 'Bincang Ambon — Talkshow Tokoh',
            'Sport Maluku' => 'Sport Maluku — Highlight Pertandingan',
            'Dialog Publik' => 'Dialog Publik — Prime Time 20.00 WIT',
            'Siaran Ulang / Dokumenter' => 'Dokumenter Malam & Siaran Ulang Loop 24 Jam',
        ];

        $foundPlaying = false;
        foreach ($regularSlots as $idx => [$start, $end, $name, $progSlug, $notes]) {
            $sH = (int) substr($start, 0, 2);
            $eH = (int) substr($end, 0, 2);
            $sBm = ($sH < 5 ? $sH + 24 : $sH) * 60;
            $eBm = ($eH <= 5 ? $eH + 24 : $eH) * 60;
            if ($eBm <= $sBm) {
                $eBm += 60;
            }
            $duration = ($eBm - $sBm) * 60;

            $status = 'waiting';
            if ($curBm >= $sBm && $curBm < $eBm) {
                $status = 'playing';
                $foundPlaying = true;
            } elseif ($curBm >= $eBm) {
                $status = 'completed';
            } elseif ($foundPlaying) {
                $status = 'next';
                $foundPlaying = false; // only mark immediate next
            }

            $assetKey = $assetLookup[$name] ?? 'Detik News Pagi — Buletin Utama';

            PlayoutItem::query()->create([
                'playout_playlist_id' => $playlist->id,
                'media_asset_id' => $mediaAssets[$assetKey]->id ?? null,
                'tv_program_id' => $programs[$progSlug]->id ?? null,
                'title' => $name,
                'item_type' => 'program',
                'scheduled_start' => $start,
                'scheduled_end' => $end,
                'duration_seconds' => $duration,
                'sort_order' => $idx + 1,
                'status' => $status,
                'actual_started_at' => in_array($status, ['playing', 'completed']) ? Carbon::now('Asia/Jayapura')->subMinutes(30) : null,
            ]);
        }

        // 11. Broadcast Logs (Riwayat Siaran)
        BroadcastLog::query()->delete();
        $logs = [
            ['playout_start', 'Maluku Pagi', 'AUTO', 'OK', 'AUTO PLAYOUT ENGINE', 'Sistem Auto Playout 24 Jam NUSA TV Indonesia aktif. Koneksi SRT Listener :10000 tersambung ke vMix Studio.', 240],
            ['auto_next', 'Detik News Pagi', 'AUTO', 'OK', 'AUTO PLAYOUT ENGINE', 'Pergantian acara otomatis sesuai rundown 06:00 WIT selesai tanpa drop frame.', 180],
            ['commercial_break', 'Spot UMKM Maluku', 'AUTO', 'OK', 'AUTO PLAYOUT ENGINE', 'Penayangan Commercial Break otomatis durasi 60 detik berhasil.', 135],
            ['program_change', 'Kabar Nusantara', 'AUTO', 'OK', 'AUTO PLAYOUT ENGINE', 'Program Kabar Nusantara mulai mengudara ke output Nginx RTMP (live.detikambon.com).', 120],
            ['vps_heartbeat', 'Sistem Playout VPS', 'AUTO', 'ONLINE', 'VPS WORKER UBUNTU', 'Heartbeat VPS OK — CPU 24%, RAM 3.1/8 GB, Bitrate 4000 kbps, SRT RTT 42 ms.', 15],
        ];
        foreach ($logs as [$type, $prog, $mode, $status, $op, $msg, $minsAgo]) {
            BroadcastLog::query()->create([
                'event_type' => $type,
                'program_name' => $prog,
                'mode' => $mode,
                'status' => $status,
                'operator_name' => $op,
                'message' => $msg,
                'logged_at' => Carbon::now('Asia/Jayapura')->subMinutes($minsAgo),
            ]);
        }

        // 12. Statistik Pengunjung dimulai dari 0 (tercatat otomatis real-time saat pengunjung membuka website)
        PageVisit::query()->delete();
    }
}
