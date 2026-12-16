<?php

namespace App\Http\Controllers;

use App\Models\BreakingNews;
use App\Models\BroadcastSchedule;
use App\Models\BroadcastSetting;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\FooterSetting;
use App\Models\NewsArticle;
use App\Models\PageVisit;
use App\Models\RedaksiContact;
use App\Models\TeamMember;
use App\Models\TvProgram;
use App\Models\Video;
use App\Services\AiportVideoAiService;
use App\Services\BroadcastScheduleService;
use App\Services\FalVideoAiService;
use App\Services\IndonesianVoiceTtsService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class TvPortalController extends Controller
{
    public function __construct(
        protected BroadcastScheduleService $scheduleService,
        protected AiportVideoAiService $aiportVideoAi,
        protected FalVideoAiService $falVideoAi,
        protected IndonesianVoiceTtsService $voiceTts
    ) {}

    protected function trackVisit(string $path, string $title): void
    {
        try {
            $today = Carbon::now('Asia/Jayapura')->toDateString();
            $updated = PageVisit::query()
                ->where('visit_date', $today)
                ->where('path', $path)
                ->increment('views_count');

            if (! $updated) {
                PageVisit::query()->create([
                    'visit_date' => $today,
                    'path' => $path,
                    'page_title' => $title,
                    'views_count' => 1,
                ]);
            }
        } catch (\Throwable) {
            // Non-blocking visitor counter
        }
    }

    protected function sharedData(): array
    {
        $live = $this->scheduleService->getLiveStatus();

        // Running text hanya mengambil Berita Utama (Headline / Breaking News) dari NewsArticle
        $headlineArticles = NewsArticle::query()
            ->with('category')
            ->published()
            ->where(function ($q) {
                $q->where('is_headline', true)
                    ->orWhere('is_breaking', true);
            })
            ->orderByDesc('is_breaking')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        if ($headlineArticles->isEmpty()) {
            $headlineArticles = NewsArticle::query()
                ->with('category')
                ->published()
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->limit(5)
                ->get();
        }

        $combinedBreaking = $headlineArticles->map(fn (NewsArticle $art) => (object) [
            'label' => $art->is_breaking ? 'BREAKING NEWS' : ($art->is_headline ? 'BERITA UTAMA' : strtoupper($art->category?->name ?? 'DETIK NEWS')),
            'content' => $art->title,
            'link_url' => '/berita/' . $art->slug,
        ])->values();

        $footerPrograms = TvProgram::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->limit(7)
            ->get();

        $redaksiContact = RedaksiContact::activeInfo();
        $footerSetting = FooterSetting::activeFooter();

        $lastHeartbeat = BroadcastSetting::getValue('vps_last_heartbeat');
        $encoderOnline = false;
        if ($lastHeartbeat) {
            try {
                $encoderOnline = Carbon::parse($lastHeartbeat)->diffInSeconds(Carbon::now('Asia/Jayapura')) <= 120;
            } catch (\Throwable) {
                $encoderOnline = false;
            }
        }

        return [
            'live' => $live,
            'encoderOnline' => $encoderOnline,
            'breakingNews' => $combinedBreaking,
            'footerPrograms' => $footerPrograms,
            'redaksiContact' => $redaksiContact,
            'footerSetting' => $footerSetting,
            'stationName' => BroadcastSetting::getValue('station_name', 'NUSA TV Indonesia'),
            'stationSubtitle' => BroadcastSetting::getValue('station_subtitle', 'Media Digital Detik Ambon'),
            'stationTagline' => BroadcastSetting::getValue('station_tagline', 'INFORMASI • INSPIRASI • SUARA MALUKU'),
            'liveStreamUrl' => $live['live_url'],
            'liveEmbedUrl' => \App\Models\PlayoutItem::buildLiveEmbedUrl((string) $live['live_url']),
            'liveHlsUrl' => BroadcastSetting::getValue('live_hls_url', 'https://stream.detikambon.com/hls/live/ch1-live-2026.m3u8'),
            'liveStreamKey' => BroadcastSetting::getValue('live_stream_key', 'ch1-live-2026'),
            'liveRtmpUrl' => BroadcastSetting::getValue('nginx_rtmp_endpoint', 'rtmp://127.0.0.1:1935/live'),
            'liveSourceLabel' => BroadcastSetting::getValue('live_stream_source_label', 'https://www.youtube.com/@detikambon.com'),
            'studioAddress' => $redaksiContact?->studio_address ?: BroadcastSetting::getValue('studio_address', 'Jl. Sultan Hairun No. 24, Kota Ambon, Maluku'),
            'redaksiEmail' => $redaksiContact?->redaksi_email ?: BroadcastSetting::getValue('redaksi_email', 'redaksi@detikambon.com'),
            'redaksiPhone' => $redaksiContact?->redaksi_phone ?: BroadcastSetting::getValue('redaksi_phone', '+62 911 384 2026'),
            'redaksiWhatsapp' => $redaksiContact?->redaksi_whatsapp ?: BroadcastSetting::getValue('redaksi_whatsapp', '+62 812 4700 2026'),
            'broadcastHours' => $redaksiContact?->broadcast_hours ?: '24 Jam Nonstop • Waktu Indonesia Timur (WIT)',
        ];
    }

    public function home(): View
    {
        $this->trackVisit('/', 'Beranda NUSA TV Indonesia');

        $programs = TvProgram::query()
            ->with('host')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $allPublishedNews = NewsArticle::query()
            ->with(['category', 'author', 'tvProgram'])
            ->published()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get();

        $headline = $allPublishedNews->firstWhere('is_headline', true) ?? $allPublishedNews->first();
        $latestNews = $allPublishedNews
            ->when($headline, fn ($col) => $col->where('id', '!=', $headline->id))
            ->take(6)
            ->values();

        $detikNewsArticles = $allPublishedNews
            ->filter(fn ($a) => $a->category?->slug === 'detik-news')
            ->take(2)
            ->values();
        if ($detikNewsArticles->count() < 2) {
            $detikNewsArticles = $allPublishedNews->take(2)->values();
        }

        $dialogMalukuArticles = $allPublishedNews
            ->filter(fn ($a) => in_array($a->category?->slug, ['dialog-maluku', 'ekonomi-daerah']))
            ->take(2)
            ->values();
        if ($dialogMalukuArticles->count() < 2) {
            $dialogMalukuArticles = $allPublishedNews->whereNotIn('id', $detikNewsArticles->pluck('id'))->take(2)->values();
        }

        $bincangAmbonArticles = $allPublishedNews
            ->filter(fn ($a) => in_array($a->category?->slug, ['bincang-ambon', 'cerita-maluku', 'ekonomi-daerah']))
            ->take(3)
            ->values();
        if ($bincangAmbonArticles->count() < 3) {
            $bincangAmbonArticles = $allPublishedNews->take(3)->values();
        }

        $sportMalukuArticles = $allPublishedNews
            ->filter(fn ($a) => in_array($a->category?->slug, ['sport-maluku', 'ekonomi-daerah', 'detik-news']))
            ->take(3)
            ->values();

        $newsWithVideo = $allPublishedNews
            ->filter(fn ($a) => $a->has_video)
            ->values();
        $latestNewsVideo = $newsWithVideo->first();

        $videos = Video::query()
            ->with('tvProgram')
            ->published()
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->limit(6)
            ->get();

        $categories = Category::query()->where('is_active', true)->orderBy('sort_order')->get();
        $specialPrograms = $this->scheduleService->getSpecialProgramsByDay();
        $presenters = TeamMember::query()
            ->where('is_active', true)
            ->orderByDesc('is_featured')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('portal.home', array_merge($this->sharedData(), [
            'programs' => $programs,
            'headline' => $headline,
            'latestNews' => $latestNews,
            'detikNewsArticles' => $detikNewsArticles,
            'dialogMalukuArticles' => $dialogMalukuArticles,
            'bincangAmbonArticles' => $bincangAmbonArticles,
            'sportMalukuArticles' => $sportMalukuArticles,
            'newsWithVideo' => $newsWithVideo,
            'latestNewsVideo' => $latestNewsVideo,
            'videos' => $videos,
            'categories' => $categories,
            'specialPrograms' => $specialPrograms,
            'presenters' => $presenters,
        ]));
    }

    public function live(): View
    {
        $this->trackVisit('/live', 'Live Streaming DetikAmbon');

        $playlist = $this->scheduleService->getActivePlayoutPlaylist();
        $featuredVideos = Video::query()
            ->with('tvProgram')
            ->published()
            ->orderByDesc('published_at')
            ->limit(4)
            ->get();

        $latestNewsVideo = NewsArticle::query()
            ->published()
            ->whereNotNull('video_file')
            ->where('video_file', '!=', '')
            ->orderByDesc('published_at')
            ->first();

        return view('portal.live', array_merge($this->sharedData(), [
            'playlist' => $playlist,
            'featuredVideos' => $featuredVideos,
            'latestNewsVideo' => $latestNewsVideo,
        ]));
    }

    public function newsIndex(Request $request, ?string $categorySlug = null): View
    {
        $this->trackVisit('/berita', 'Detik News - Berita Maluku');

        $activeCategory = $categorySlug
            ? Category::query()->where('slug', $categorySlug)->firstOrFail()
            : null;

        $search = trim((string) $request->query('q', ''));

        $articles = NewsArticle::query()
            ->with(['category', 'author', 'tvProgram'])
            ->published()
            ->when($activeCategory, fn ($q) => $q->where('category_id', $activeCategory->id))
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%");
            }))
            ->orderByDesc('published_at')
            ->paginate(9)
            ->withQueryString();

        $categories = Category::query()->where('is_active', true)->orderBy('sort_order')->get();
        $popularNews = NewsArticle::query()->published()->orderByDesc('views')->limit(5)->get();

        return view('portal.news-index', array_merge($this->sharedData(), [
            'articles' => $articles,
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'popularNews' => $popularNews,
            'search' => $search,
        ]));
    }

    public function newsShow(string $slug): View
    {
        $article = NewsArticle::query()
            ->with(['category', 'author', 'tvProgram'])
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $article->increment('views');
        $this->trackVisit('/berita/' . $slug, $article->title);

        $related = NewsArticle::query()
            ->with('category')
            ->published()
            ->where('id', '!=', $article->id)
            ->where('category_id', $article->category_id)
            ->orderByDesc('published_at')
            ->limit(4)
            ->get();

        if ($related->count() < 4) {
            $extra = NewsArticle::query()
                ->with('category')
                ->published()
                ->where('id', '!=', $article->id)
                ->whereNotIn('id', $related->pluck('id'))
                ->orderByDesc('published_at')
                ->limit(4 - $related->count())
                ->get();
            $related = $related->concat($extra);
        }

        return view('portal.news-show', array_merge($this->sharedData(), [
            'article' => $article,
            'related' => $related,
        ]));
    }

    public function programsIndex(): View
    {
        $this->trackVisit('/program-tv', 'Program TV NUSA TV Indonesia');

        $programs = TvProgram::query()
            ->with(['host', 'videos'])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $specialPrograms = $this->scheduleService->getSpecialProgramsByDay();

        return view('portal.programs-index', array_merge($this->sharedData(), [
            'programs' => $programs,
            'specialPrograms' => $specialPrograms,
        ]));
    }

    public function programShow(string $slug): View
    {
        if ($slug === 'ruang-produksi') {
            return $this->productionRoom();
        }

        $program = TvProgram::query()
            ->with(['host', 'teamMembers', 'schedules' => fn ($q) => $q->where('is_active', true)->orderBy('start_time')])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->first();

        if (! $program && $slug === 'hiburan') {
            $program = TvProgram::query()->firstOrCreate(
                ['slug' => 'hiburan'],
                [
                    'name' => 'HIBURAN',
                    'tagline' => 'Musik, seni, komedi, dan hiburan kreatif Maluku.',
                    'description' => 'Program hiburan unggulan NUSA TV Indonesia yang menghadirkan sajian musik Ambon City of Music, pentas seni daerah, komedi segar, hingga hiburan keluarga khas kepulauan Maluku.',
                    'thumbnail' => '/images/tv/program-bincang-ambon.jpg',
                    'schedule_label' => 'Setiap Minggu • 17.00 WIT',
                    'category' => 'Hiburan',
                    'is_featured' => true,
                    'is_active' => true,
                    'sort_order' => 8,
                ]
            );
            $program->load(['host', 'teamMembers', 'schedules' => fn ($q) => $q->where('is_active', true)->orderBy('start_time')]);
        }

        if (! $program) {
            abort(404);
        }

        $this->trackVisit('/program/' . $slug, $program->name);

        $articles = NewsArticle::query()
            ->with(['category', 'author'])
            ->published()
            ->where(function ($q) use ($program) {
                $q->where('tv_program_id', $program->id)
                    ->orWhereHas('category', fn ($c) => $c->where('slug', $program->slug));
            })
            ->orderByDesc('published_at')
            ->limit(6)
            ->get();

        $videos = Video::query()
            ->published()
            ->where('tv_program_id', $program->id)
            ->orderByDesc('published_at')
            ->limit(6)
            ->get();

        $otherPrograms = TvProgram::query()
            ->where('is_active', true)
            ->where('id', '!=', $program->id)
            ->orderBy('sort_order')
            ->limit(6)
            ->get();

        return view('portal.program-show', array_merge($this->sharedData(), [
            'program' => $program,
            'articles' => $articles,
            'videos' => $videos,
            'otherPrograms' => $otherPrograms,
        ]));
    }

    public function productionRoom(): View
    {
        if (! session('production_room_unlocked', false)) {
            return view('portal.production-login', $this->sharedData());
        }

        $this->trackVisit('/ruang-produksi', 'Ruang Produksi NusaTV Detik Ambon');

        $program = TvProgram::query()
            ->with(['host', 'teamMembers'])
            ->where('slug', 'ruang-produksi')
            ->where('is_active', true)
            ->first();

        $articles = $program
            ? NewsArticle::query()
                ->with(['category', 'author'])
                ->published()
                ->where(function ($q) use ($program) {
                    $q->where('tv_program_id', $program->id)
                        ->orWhereHas('category', fn ($c) => $c->where('slug', $program->slug));
                })
                ->orderByDesc('published_at')
                ->limit(6)
                ->get()
            : collect();

        $videos = $program
            ? Video::query()
                ->published()
                ->where('tv_program_id', $program->id)
                ->orderByDesc('published_at')
                ->limit(6)
                ->get()
            : collect();

        $activeProvider = $this->resolveVideoAiProvider();
        $aiConfigured = $activeProvider === 'aiport'
            ? $this->aiportVideoAi->isConfigured()
            : $this->falVideoAi->isConfigured();
        $aiProviderLabel = $activeProvider === 'aiport' ? 'AIport (aiport.id)' : 'fal.ai';

        return view('portal.production-room', array_merge($this->sharedData(), [
            'program' => $program,
            'articles' => $articles,
            'videos' => $videos,
            'falConfigured' => $aiConfigured,
            'aiProvider' => $activeProvider,
            'aiProviderLabel' => $aiProviderLabel,
            'voiceCatalog' => array_values(IndonesianVoiceTtsService::voiceCatalog()),
        ]));
    }

    public function productionLogin(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'password' => 'required|string|max:120',
        ], [
            'password.required' => 'Password Ruang Produksi wajib diisi.',
        ]);

        BroadcastSetting::flushMemo();
        $expectedPassword = trim((string) BroadcastSetting::getValue('production_room_password', 'produksi2026'));
        if ($expectedPassword === '') {
            $expectedPassword = 'produksi2026';
        }

        $inputPassword = trim((string) $validated['password']);

        if (! hash_equals($expectedPassword, $inputPassword)) {
            return back()
                ->withErrors(['password' => 'Password Ruang Produksi tidak sesuai. Silakan coba lagi.'])
                ->onlyInput();
        }

        $request->session()->regenerate();
        $request->session()->put('production_room_unlocked', true);

        return redirect()->route('production.room');
    }

    public function productionLogout(Request $request): RedirectResponse
    {
        $request->session()->forget('production_room_unlocked');

        return redirect()
            ->route('production.room')
            ->with('status', 'Akses Ruang Produksi telah dikunci kembali.');
    }

    public function productionTts(Request $request): Response
    {
        if (! session('production_room_unlocked', false)) {
            return response('Akses ditolak. Silakan login ke Ruang Produksi.', 403);
        }

        $rawText = trim((string) $request->query('text', ''));
        if ($rawText === '') {
            return response('Teks narasi kosong.', 422);
        }

        $voiceId = (string) $request->query('voice', 'anchor_female_nadya');
        $rateOffset = max(-25, min(25, (int) $request->query('rate', 0)));
        $pitchOffset = max(-20, min(20, (int) $request->query('pitch', 0)));

        $result = $this->voiceTts->synthesize($rawText, $voiceId, $rateOffset, $pitchOffset);
        if (! $result['audio']) {
            return response('Layanan TTS tidak tersedia saat ini.', 503);
        }

        $voice = $result['voice'];

        return response($result['audio'], 200, [
            'Content-Type' => $result['content_type'] ?? 'audio/mpeg',
            'Content-Length' => (string) strlen($result['audio']),
            'Cache-Control' => ! empty($voice['is_cloned']) ? 'no-cache' : 'public, max-age=3600',
            'Accept-Ranges' => 'bytes',
            'X-TTS-Engine' => $result['engine'],
            'X-TTS-Voice-Id' => $voice['id'],
            'X-TTS-Voice-Gender' => $voice['gender'],
            'X-TTS-Dsp-Profile' => (string) ($voice['dsp_profile'] ?? 'anchor_warm'),
            'X-TTS-Fallback-Rate' => (string) ($voice['fallback_rate'] ?? 1.0),
            'X-TTS-Fallback-Pitch' => (string) ($voice['fallback_pitch'] ?? 1.0),
        ]);
    }

    public function productionVoiceCloneStore(Request $request): JsonResponse
    {
        if (! session('production_room_unlocked', false)) {
            return response()->json(['ok' => false, 'message' => 'Akses ditolak. Silakan login ke Ruang Produksi.'], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:48',
            'gender' => 'required|in:male,female',
            'role' => 'required|in:news_anchor,dubbing',
            'audio_data' => 'required|string|max:8000000',
            'detected_pitch_hz' => 'nullable|integer|min:75|max:340',
            'bass_db' => 'nullable|numeric|min:-8|max:12',
            'mid_db' => 'nullable|numeric|min:-8|max:12',
            'treble_db' => 'nullable|numeric|min:-8|max:12',
        ]);

        $entry = $this->voiceTts->saveClonedVoice($validated, (string) $request->getHost());

        return response()->json([
            'ok' => true,
            'voice' => $entry,
            'catalog' => array_values(IndonesianVoiceTtsService::voiceCatalog()),
        ], 200, [], JSON_INVALID_UTF8_SUBSTITUTE);
    }

    public function productionVoiceCloneDestroy(Request $request, string $voiceId): JsonResponse
    {
        if (! session('production_room_unlocked', false)) {
            return response()->json(['ok' => false, 'message' => 'Akses ditolak.'], 403);
        }

        if (! str_starts_with($voiceId, 'clone_')) {
            return response()->json(['ok' => false, 'message' => 'Suara bawaan tidak dapat dihapus.'], 422);
        }

        $deleted = $this->voiceTts->deleteClonedVoice($voiceId);

        return response()->json([
            'ok' => $deleted,
            'catalog' => array_values(IndonesianVoiceTtsService::voiceCatalog()),
        ], 200, [], JSON_INVALID_UTF8_SUBSTITUTE);
    }

    protected function resolveVideoAiProvider(): string
    {
        $configured = strtolower(trim((string) BroadcastSetting::getValue(
            'video_ai_provider',
            (string) config('services.video_ai.provider', 'auto')
        )));

        if ($configured === 'aiport') {
            return 'aiport';
        }
        if ($configured === 'fal') {
            return 'fal';
        }

        if ($this->aiportVideoAi->isConfigured()) {
            return 'aiport';
        }
        if ($this->falVideoAi->isConfigured()) {
            return 'fal';
        }

        return 'aiport';
    }

    public function productionAiGenerate(Request $request): JsonResponse
    {
        if (! session('production_room_unlocked', false)) {
            return response()->json(['ok' => false, 'message' => 'Akses ditolak. Silakan login ke Ruang Produksi.'], 403);
        }

        $validated = $request->validate([
            'prompt' => 'required|string|max:15000',
            'image_source' => 'nullable|string|max:6000000',
            'animation_mode' => 'nullable|string|in:auto,presenter,field,cinematic,video',
            'aspect_ratio' => 'nullable|string|in:16:9,9:16,1:1,4:5,4:3,3:4',
            'duration' => 'nullable|string|max:10',
            'resolution' => 'nullable|string|in:480p,720p,1080p',
            'camera_movement' => 'nullable|string|max:80',
            'focal_region' => 'nullable|string|max:80',
            'voice_id' => 'nullable|string|max:60',
            'voice_rate' => 'nullable|integer|min:-25|max:25',
            'voice_pitch' => 'nullable|integer|min:-20|max:20',
        ]);

        $provider = $this->resolveVideoAiProvider();
        $result = $provider === 'aiport'
            ? $this->aiportVideoAi->submitJob($validated)
            : $this->falVideoAi->submitJob($validated, (string) $request->getHost());

        return response()->json($result, 200, [], JSON_INVALID_UTF8_SUBSTITUTE);
    }

    public function productionAiStatus(Request $request): JsonResponse
    {
        if (! session('production_room_unlocked', false)) {
            return response()->json(['ok' => false, 'status' => 'FAILED', 'message' => 'Akses ditolak.'], 403);
        }

        $statusUrl = (string) $request->query('status_url', '');
        $responseUrl = (string) $request->query('response_url', '');

        $aiportPrefix = $this->aiportVideoAi->getBaseUrl() . '/v1/jobs/';
        $result = str_starts_with($statusUrl, $aiportPrefix)
            ? $this->aiportVideoAi->pollJob($statusUrl)
            : $this->falVideoAi->pollJob($statusUrl, $responseUrl);

        return response()->json($result, 200, [], JSON_INVALID_UTF8_SUBSTITUTE);
    }

    protected function splitTtsChunks(string $text, int $maxLength = 175): array
    {
        $sentences = preg_split('/(?<=[.!?])\s+/', $text) ?: [$text];
        $chunks = [];
        $current = '';

        foreach ($sentences as $sentence) {
            $sentence = trim($sentence);
            if ($sentence === '') {
                continue;
            }

            if (mb_strlen($sentence) > $maxLength) {
                if ($current !== '') {
                    $chunks[] = $current;
                    $current = '';
                }
                $words = preg_split('/\s+/', $sentence) ?: [$sentence];
                $part = '';
                foreach ($words as $word) {
                    $candidate = $part === '' ? $word : ($part . ' ' . $word);
                    if (mb_strlen($candidate) > $maxLength && $part !== '') {
                        $chunks[] = $part;
                        $part = $word;
                    } else {
                        $part = $candidate;
                    }
                }
                if ($part !== '') {
                    $chunks[] = $part;
                }
                continue;
            }

            $candidate = $current === '' ? $sentence : ($current . ' ' . $sentence);
            if (mb_strlen($candidate) > $maxLength && $current !== '') {
                $chunks[] = $current;
                $current = $sentence;
            } else {
                $current = $candidate;
            }
        }

        if ($current !== '') {
            $chunks[] = $current;
        }

        return $chunks ?: [mb_substr($text, 0, $maxLength)];
    }

    public function schedule(Request $request): View
    {
        $this->trackVisit('/jadwal-siaran', 'Jadwal Siaran 24 Jam WIT');

        $days = [
            'monday' => 'Senin',
            'tuesday' => 'Selasa',
            'wednesday' => 'Rabu',
            'thursday' => 'Kamis',
            'friday' => 'Jumat',
            'saturday' => 'Sabtu',
            'sunday' => 'Minggu',
        ];

        $todayKey = $this->scheduleService->getTodayDayKey();
        $selectedDay = $request->query('hari', $todayKey);
        if (! array_key_exists($selectedDay, $days)) {
            $selectedDay = $todayKey;
        }

        $daySchedule = $this->scheduleService->getScheduleForDay($selectedDay);
        $specialPrograms = $this->scheduleService->getSpecialProgramsByDay();

        return view('portal.schedule', array_merge($this->sharedData(), [
            'days' => $days,
            'todayKey' => $todayKey,
            'selectedDay' => $selectedDay,
            'daySchedule' => $daySchedule,
            'specialPrograms' => $specialPrograms,
        ]));
    }

    public function videosIndex(Request $request): View
    {
        $this->trackVisit('/video', 'Video Tayangan Ulang (VOD)');

        $programSlug = $request->query('program');
        $videos = Video::query()
            ->with(['tvProgram', 'category'])
            ->published()
            ->when($programSlug, fn ($q) => $q->whereHas('tvProgram', fn ($p) => $p->where('slug', $programSlug)))
            ->orderByDesc('published_at')
            ->paginate(9)
            ->withQueryString();

        $programs = TvProgram::query()->where('is_active', true)->orderBy('sort_order')->get();

        return view('portal.videos-index', array_merge($this->sharedData(), [
            'videos' => $videos,
            'programs' => $programs,
            'activeProgramSlug' => $programSlug,
        ]));
    }

    public function videoShow(string $slug): View
    {
        $video = Video::query()
            ->with(['tvProgram', 'category'])
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $video->increment('views');
        $this->trackVisit('/video/' . $slug, $video->title);

        $relatedVideos = Video::query()
            ->with('tvProgram')
            ->published()
            ->where('id', '!=', $video->id)
            ->orderByDesc('published_at')
            ->limit(4)
            ->get();

        return view('portal.video-show', array_merge($this->sharedData(), [
            'video' => $video,
            'relatedVideos' => $relatedVideos,
        ]));
    }

    public function about(): View
    {
        $this->trackVisit('/tentang-kami', 'Tentang Kami - NUSA TV Indonesia');

        $team = TeamMember::query()->with('tvProgram')->where('is_active', true)->orderBy('id')->get();
        $programsCount = TvProgram::query()->where('is_active', true)->count();

        return view('portal.about', array_merge($this->sharedData(), [
            'team' => $team,
            'programsCount' => $programsCount,
        ]));
    }

    public function contact(): View
    {
        $this->trackVisit('/kontak', 'Kontak Redaksi NUSA TV Indonesia');

        return view('portal.contact', $this->sharedData());
    }

    public function storeContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:40',
            'subject' => 'required|string|max:180',
            'message' => 'required|string|max:3000',
        ]);

        ContactMessage::query()->create($validated);

        return redirect()
            ->route('contact')
            ->with('success', 'Terima kasih! Pesan Anda telah diterima oleh Tim Redaksi NUSA TV Indonesia – Media Digital Detik Ambon.');
    }
}
