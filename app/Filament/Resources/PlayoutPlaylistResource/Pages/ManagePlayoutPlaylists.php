<?php

namespace App\Filament\Resources\PlayoutPlaylistResource\Pages;

use App\Filament\Resources\PlayoutPlaylistResource;
use App\Models\BroadcastLog;
use App\Models\BroadcastSetting;
use App\Models\MediaAsset;
use App\Models\PlayoutItem;
use App\Models\PlayoutPlaylist;
use App\Services\BroadcastScheduleService;
use Carbon\Carbon;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Page;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ManagePlayoutPlaylists extends Page
{
    protected static string $resource = PlayoutPlaylistResource::class;

    protected static string $view = 'filament.pages.playout-client';

    protected static ?string $title = 'Playout Client — Playlist & Rundown Siaran';

    public ?int $selectedPlaylistId = null;

    public string $playlistName = '';

    public string $broadcastDate = '';

    public string $playlistMode = 'auto';

    public bool $playlistLoop = true;

    public bool $playlistActive = true;

    public string $startTimeAnchor = '14:00:00';

    public string $playlistNotes = '';

    public bool $showCreateModal = false;

    public string $newPlaylistName = '';

    public string $newPlaylistDate = '';

    public string $newPlaylistStart = '14:00:00';

    public string $urlTitle = '';

    public string $urlSource = '';

    public string $urlDuration = '05:00';

    public string $urlType = 'program';

    public string $librarySearch = '';

    public string $youtubeRtmpUrl = 'rtmp://a.rtmp.youtube.com/live2';

    public string $youtubeStreamKey = '';

    public bool $youtubePushEnabled = true;

    public string $facebookRtmpUrl = 'rtmps://live-api-s.facebook.com:443/rtmp/';

    public string $facebookStreamKey = '';

    public bool $facebookPushEnabled = false;

    public function mount(): void
    {
        PlayoutItem::ensureVideoColumnsExist();

        $this->youtubeRtmpUrl = (string) BroadcastSetting::getValue('youtube_rtmp_url', 'rtmp://a.rtmp.youtube.com/live2');
        $this->youtubeStreamKey = (string) BroadcastSetting::getValue('youtube_stream_key', '');
        $this->youtubePushEnabled = BroadcastSetting::getValue('youtube_push_enabled', '1') === '1';

        $this->facebookRtmpUrl = (string) BroadcastSetting::getValue('facebook_rtmp_url', 'rtmps://live-api-s.facebook.com:443/rtmp/');
        $this->facebookStreamKey = (string) BroadcastSetting::getValue('facebook_stream_key', '');
        $this->facebookPushEnabled = BroadcastSetting::getValue('facebook_push_enabled', '0') === '1';

        $active = app(BroadcastScheduleService::class)->getActivePlayoutPlaylist()
            ?? PlayoutPlaylist::query()->orderByDesc('broadcast_date')->orderByDesc('id')->first();

        $nowWit = Carbon::now('Asia/Jayapura');
        $this->newPlaylistDate = $nowWit->toDateString();
        $this->newPlaylistStart = $nowWit->format('H:00:00');

        if ($active) {
            // If stuck in MANUAL mode on an already-expired clip, auto-restore AUTO WIT schedule sync
            if (strtoupper((string) BroadcastSetting::getValue('playout_mode', 'AUTO')) === 'MANUAL') {
                $stuckPlaying = $active->items->firstWhere('status', 'playing');
                if ($stuckPlaying && $this->isItemExpiredByWitClock($stuckPlaying, $nowWit)) {
                    BroadcastSetting::setValue('playout_mode', 'AUTO', 'playout');
                    $active->update(['mode' => 'auto']);
                    app(BroadcastScheduleService::class)->getLiveStatus($nowWit);
                    $active->refresh();
                }
            }
            $this->loadPlaylistState($active);
        } else {
            $this->broadcastDate = $nowWit->toDateString();
            $this->startTimeAnchor = $nowWit->format('H:00:00');
        }
    }

    protected function loadPlaylistState(PlayoutPlaylist $playlist): void
    {
        $playlist->load('items');
        $this->selectedPlaylistId = $playlist->id;
        $this->playlistName = (string) $playlist->name;
        $this->broadcastDate = $playlist->broadcast_date?->toDateString() ?? Carbon::now('Asia/Jayapura')->toDateString();
        $this->playlistMode = strtolower((string) ($playlist->mode ?: 'auto'));
        $this->playlistLoop = (bool) $playlist->is_loop;
        $this->playlistActive = (bool) $playlist->is_active;
        $this->playlistNotes = (string) ($playlist->notes ?? '');

        $firstItem = $playlist->items->first();
        $this->startTimeAnchor = $firstItem && filled($firstItem->scheduled_start)
            ? PlayoutItem::normalizeTimeString((string) $firstItem->scheduled_start)
            : Carbon::now('Asia/Jayapura')->format('H:00:00');
    }

    protected function getCurrentPlaylist(): ?PlayoutPlaylist
    {
        if (! $this->selectedPlaylistId) {
            return null;
        }

        return PlayoutPlaylist::query()
            ->with(['items.mediaAsset', 'items.tvProgram'])
            ->find($this->selectedPlaylistId);
    }

    public function selectPlaylist($playlistId): void
    {
        $playlist = PlayoutPlaylist::query()->find((int) $playlistId);
        if ($playlist) {
            $this->loadPlaylistState($playlist);
        }
    }

    public function openCreatePlaylist(): void
    {
        $nowWit = Carbon::now('Asia/Jayapura');
        $this->newPlaylistName = 'Rundown Siaran — ' . $nowWit->translatedFormat('d M Y');
        $this->newPlaylistDate = $nowWit->toDateString();
        $this->newPlaylistStart = $nowWit->format('H:00:00');
        $this->showCreateModal = true;
    }

    public function createNewPlaylist(): void
    {
        $name = trim($this->newPlaylistName);
        if ($name === '') {
            Notification::make()->title('Nama playlist wajib diisi')->warning()->send();

            return;
        }

        $playlist = PlayoutPlaylist::query()->create([
            'name' => $name,
            'broadcast_date' => $this->newPlaylistDate ?: Carbon::now('Asia/Jayapura')->toDateString(),
            'mode' => 'auto',
            'is_loop' => true,
            'is_active' => true,
            'status' => 'scheduled',
        ]);

        $this->loadPlaylistState($playlist);
        $this->startTimeAnchor = PlayoutItem::normalizeTimeString($this->newPlaylistStart ?: '14:00:00');
        $this->showCreateModal = false;

        Notification::make()
            ->title("Playlist \"{$playlist->name}\" dibuat & diaktifkan!")
            ->success()
            ->send();
    }

    public function saveYoutubeEncoderSettings(): void
    {
        $ytRtmp = rtrim(trim($this->youtubeRtmpUrl), '/') ?: 'rtmp://a.rtmp.youtube.com/live2';
        $ytKey = trim($this->youtubeStreamKey);

        $fbRtmp = rtrim(trim($this->facebookRtmpUrl), '/') ?: 'rtmps://live-api-s.facebook.com:443/rtmp';
        $fbKey = trim($this->facebookStreamKey);

        // Auto-enable Facebook push if user just pasted a Facebook Stream Key
        if ($fbKey !== '' && ! $this->facebookPushEnabled && BroadcastSetting::getValue('facebook_stream_key', '') === '') {
            $this->facebookPushEnabled = true;
        }

        BroadcastSetting::setValue('youtube_rtmp_url', $ytRtmp, 'streaming');
        BroadcastSetting::setValue('youtube_stream_key', $ytKey, 'streaming');
        BroadcastSetting::setValue('youtube_push_enabled', $this->youtubePushEnabled ? '1' : '0', 'streaming');

        BroadcastSetting::setValue('facebook_rtmp_url', $fbRtmp, 'streaming');
        BroadcastSetting::setValue('facebook_stream_key', $fbKey, 'streaming');
        BroadcastSetting::setValue('facebook_push_enabled', $this->facebookPushEnabled ? '1' : '0', 'streaming');

        $activeTargets = [];
        if ($this->youtubePushEnabled && $ytKey !== '') {
            $activeTargets[] = 'YouTube Live';
        }
        if ($this->facebookPushEnabled && $fbKey !== '') {
            $activeTargets[] = 'Facebook Live';
        }

        Notification::make()
            ->title('Pengaturan Output Live (YouTube & Facebook) disimpan!')
            ->body($activeTargets !== []
                ? 'Target aktif: ' . implode(' + ', $activeTargets) . '. Encoder akan otomatis menyambung dalam beberapa detik.'
                : 'Masukkan Stream Key YouTube dan/atau Facebook lalu centang Aktifkan.')
            ->success()
            ->send();
    }

    public function savePlaylistSettings(): void
    {
        $playlist = $this->getCurrentPlaylist();
        if (! $playlist) {
            return;
        }

        $name = trim($this->playlistName);
        if ($name === '') {
            Notification::make()->title('Nama playlist tidak boleh kosong')->warning()->send();

            return;
        }

        $playlist->update([
            'name' => $name,
            'broadcast_date' => $this->broadcastDate ?: Carbon::now('Asia/Jayapura')->toDateString(),
            'mode' => in_array($this->playlistMode, ['auto', 'manual'], true) ? $this->playlistMode : 'auto',
            'is_loop' => $this->playlistLoop,
            'is_active' => $this->playlistActive,
            'notes' => $this->playlistNotes ?: null,
        ]);

        Notification::make()
            ->title('Pengaturan playlist disimpan & disinkronkan!')
            ->success()
            ->send();
    }

    public function deleteCurrentPlaylist(): void
    {
        $playlist = $this->getCurrentPlaylist();
        if (! $playlist) {
            return;
        }

        $deletedName = $playlist->name;
        $playlist->delete();

        $next = PlayoutPlaylist::query()->orderByDesc('is_active')->orderByDesc('broadcast_date')->orderByDesc('id')->first();
        if ($next) {
            $this->loadPlaylistState($next);
        } else {
            $this->selectedPlaylistId = null;
            $this->playlistName = '';
        }

        Notification::make()
            ->title("Playlist \"{$deletedName}\" dihapus.")
            ->warning()
            ->send();
    }

    protected function resolveNextStartAndOrder(PlayoutPlaylist $playlist): array
    {
        $lastItem = $playlist->items()->orderByDesc('sort_order')->orderByDesc('id')->first();
        if (! $lastItem) {
            $start = PlayoutItem::normalizeTimeString($this->startTimeAnchor ?: Carbon::now('Asia/Jayapura')->format('H:00:00'));

            return [$start, 1];
        }

        $nextOrder = (int) $lastItem->sort_order + 1;

        if (filled($lastItem->scheduled_end)) {
            $start = PlayoutItem::normalizeTimeString((string) $lastItem->scheduled_end);
        } else {
            $sec = (PlayoutItem::timeToSeconds((string) $lastItem->scheduled_start) + max(60, (int) ($lastItem->duration_seconds ?: 300))) % 86400;
            $start = self::secondsToTime($sec);
        }

        return [$start, $nextOrder];
    }

    public static function secondsToTime(int $seconds): string
    {
        $seconds = (($seconds % 86400) + 86400) % 86400;
        $h = intdiv($seconds, 3600);
        $m = intdiv($seconds % 3600, 60);
        $s = $seconds % 60;

        return sprintf('%02d:%02d:%02d', $h, $m, $s);
    }

    public static function parseDurationInput(string $input, int $fallback = 300): int
    {
        $input = trim($input);
        if ($input === '') {
            return $fallback;
        }

        if (preg_match('/^(\d{1,2}):(\d{1,2}):(\d{1,2})$/', $input, $m)) {
            return max(5, ((int) $m[1] * 3600) + ((int) $m[2] * 60) + (int) $m[3]);
        }

        if (preg_match('/^(\d{1,3}):(\d{1,2})$/', $input, $m)) {
            return max(5, ((int) $m[1] * 60) + (int) $m[2]);
        }

        if (is_numeric($input)) {
            return max(5, (int) round((float) $input * 60));
        }

        return $fallback;
    }

    protected function prettifyFilename(string $filename): string
    {
        $base = pathinfo($filename, PATHINFO_FILENAME);
        $base = preg_replace('/^\d+_[A-Za-z0-9]+_/', '', (string) $base) ?: $base;
        $base = str_replace(['-', '_'], ' ', $base);
        $base = preg_replace('/\s+/', ' ', trim($base)) ?: 'Materi Siaran';

        return Str::limit(Str::title($base), 110, '');
    }

    public function addUploadedClip(string $path, string $originalName, int $durationSeconds = 0, string $itemType = 'program'): void
    {
        $playlist = $this->getCurrentPlaylist();
        if (! $playlist) {
            $this->newPlaylistName = 'Rundown Siaran — ' . Carbon::now('Asia/Jayapura')->translatedFormat('d M Y');
            $this->createNewPlaylist();
            $playlist = $this->getCurrentPlaylist();
        }
        if (! $playlist) {
            return;
        }

        [$startStr, $order] = $this->resolveNextStartAndOrder($playlist);
        $dur = $durationSeconds >= 5 ? $durationSeconds : 240;
        $startSec = PlayoutItem::timeToSeconds($startStr);
        $endStr = self::secondsToTime($startSec + $dur);

        PlayoutItem::query()->create([
            'playout_playlist_id' => $playlist->id,
            'video_file' => ltrim($path, '/'),
            'title' => $this->prettifyFilename($originalName),
            'item_type' => in_array($itemType, ['program', 'commercial', 'bumper', 'breaking', 'live'], true) ? $itemType : 'program',
            'scheduled_start' => $startStr,
            'scheduled_end' => $endStr,
            'duration_seconds' => $dur,
            'sort_order' => $order,
            'status' => 'waiting',
        ]);
    }

    protected function resolveInsertPosition(PlayoutPlaylist $playlist, ?int $afterItemId): int
    {
        $items = $playlist->items()->orderBy('sort_order')->orderBy('id')->get()->values();
        // Normalize existing sort_orders first so insertion position is exact
        foreach ($items as $idx => $existing) {
            if ((int) $existing->sort_order !== $idx + 1) {
                $existing->sort_order = $idx + 1;
                $existing->saveQuietly();
            }
        }

        if ($afterItemId) {
            $anchor = $items->firstWhere('id', $afterItemId);
            if ($anchor) {
                return (int) $anchor->sort_order + 1;
            }
        }

        $playing = $items->firstWhere('status', 'playing');
        if ($playing) {
            return (int) $playing->sort_order + 1;
        }

        return 1;
    }

    public function insertUploadedClipAfter(
        ?int $afterItemId,
        string $path,
        string $originalName,
        int $durationSeconds = 0,
        string $customTitle = '',
        string $itemType = 'breaking',
        bool $playNow = false
    ): void {
        $playlist = $this->getCurrentPlaylist();
        if (! $playlist) {
            return;
        }

        $insertOrder = $this->resolveInsertPosition($playlist, $afterItemId);

        PlayoutItem::query()
            ->where('playout_playlist_id', $playlist->id)
            ->where('sort_order', '>=', $insertOrder)
            ->increment('sort_order');

        $dur = $durationSeconds >= 5 ? $durationSeconds : 180;
        $title = trim($customTitle) !== '' ? trim($customTitle) : $this->prettifyFilename($originalName);
        $validType = in_array($itemType, ['program', 'commercial', 'bumper', 'breaking', 'live'], true) ? $itemType : 'breaking';

        $created = PlayoutItem::query()->create([
            'playout_playlist_id' => $playlist->id,
            'video_file' => ltrim($path, '/'),
            'title' => $title,
            'item_type' => $validType,
            'scheduled_start' => $this->startTimeAnchor ?: '14:00:00',
            'scheduled_end' => self::secondsToTime(PlayoutItem::timeToSeconds($this->startTimeAnchor ?: '14:00:00') + $dur),
            'duration_seconds' => $dur,
            'sort_order' => $insertOrder,
            'status' => 'waiting',
        ]);

        $this->recalculateScheduleTimes();

        if ($playNow) {
            $this->scheduleItemImmediateAuto($playlist, $created);

            Notification::make()
                ->title("ON AIR Sekarang (Sesuai Jam WIT): {$title}")
                ->success()
                ->send();

            return;
        }

        Notification::make()
            ->title("Disisipkan di posisi #{$insertOrder}: {$title}")
            ->success()
            ->send();
    }

    public function insertUrlClipAfter(
        ?int $afterItemId,
        string $customTitle,
        string $rawInput,
        string $durationInput = '05:00',
        string $itemType = 'live',
        bool $playNow = false
    ): void {
        $playlist = $this->getCurrentPlaylist();
        if (! $playlist) {
            return;
        }

        $rawInput = trim($rawInput);
        if ($rawInput === '') {
            Notification::make()->title('Masukkan URL Video / Live Berita terlebih dahulu')->warning()->send();

            return;
        }

        $resolved = PlayoutItem::normalizeExternalMediaInput($rawInput);
        $url = $resolved['url'];
        $defaultTitle = match ($resolved['kind']) {
            'youtube_stream_key', 'youtube_live' => 'Live Berita Studio',
            'youtube_video' => 'Breaking News Video',
            default => $this->prettifyFilename((string) parse_url($url, PHP_URL_PATH) ?: 'Breaking News'),
        };

        $title = trim($customTitle) !== '' ? trim($customTitle) : $defaultTitle;
        $dur = self::parseDurationInput($durationInput, 300);
        $validType = in_array($itemType, ['program', 'commercial', 'bumper', 'breaking', 'live'], true) ? $itemType : 'live';

        $insertOrder = $this->resolveInsertPosition($playlist, $afterItemId);

        PlayoutItem::query()
            ->where('playout_playlist_id', $playlist->id)
            ->where('sort_order', '>=', $insertOrder)
            ->increment('sort_order');

        $created = PlayoutItem::query()->create([
            'playout_playlist_id' => $playlist->id,
            'video_url' => $url,
            'title' => $title,
            'item_type' => $validType,
            'scheduled_start' => $this->startTimeAnchor ?: '14:00:00',
            'scheduled_end' => self::secondsToTime(PlayoutItem::timeToSeconds($this->startTimeAnchor ?: '14:00:00') + $dur),
            'duration_seconds' => $dur,
            'sort_order' => $insertOrder,
            'status' => 'waiting',
        ]);

        $this->recalculateScheduleTimes();

        if ($playNow) {
            $this->scheduleItemImmediateAuto($playlist, $created);

            Notification::make()
                ->title("ON AIR Sekarang (Sesuai Jam WIT): {$title}")
                ->success()
                ->send();

            return;
        }

        Notification::make()
            ->title("Disisipkan di posisi #{$insertOrder}: {$title}")
            ->success()
            ->send();
    }

    public function addUrlClip(): void
    {
        $playlist = $this->getCurrentPlaylist();
        if (! $playlist) {
            Notification::make()->title('Buat atau pilih playlist terlebih dahulu')->warning()->send();

            return;
        }

        $rawInput = trim($this->urlSource);
        if ($rawInput === '') {
            Notification::make()->title('Masukkan URL YouTube, Stream Key, atau tautan Video/MP3 terlebih dahulu')->warning()->send();

            return;
        }

        $resolved = PlayoutItem::normalizeExternalMediaInput($rawInput);
        $url = $resolved['url'];
        $defaultTitle = match ($resolved['kind']) {
            'youtube_stream_key', 'youtube_live' => 'Live Streaming YouTube',
            'youtube_video' => 'Siaran YouTube',
            default => $this->prettifyFilename((string) parse_url($url, PHP_URL_PATH) ?: 'Siaran URL'),
        };

        $title = trim($this->urlTitle) !== '' ? trim($this->urlTitle) : $defaultTitle;
        $dur = self::parseDurationInput($this->urlDuration, 300);

        [$startStr, $order] = $this->resolveNextStartAndOrder($playlist);
        $startSec = PlayoutItem::timeToSeconds($startStr);
        $endStr = self::secondsToTime($startSec + $dur);

        $itemType = in_array($this->urlType, ['program', 'commercial', 'bumper', 'breaking', 'live'], true)
            ? $this->urlType
            : 'program';

        if ($resolved['kind'] === 'youtube_stream_key' && $itemType === 'program') {
            $itemType = 'live';
        }

        PlayoutItem::query()->create([
            'playout_playlist_id' => $playlist->id,
            'video_url' => $url,
            'title' => $title,
            'item_type' => $itemType,
            'scheduled_start' => $startStr,
            'scheduled_end' => $endStr,
            'duration_seconds' => $dur,
            'sort_order' => $order,
            'status' => 'waiting',
        ]);

        $this->urlTitle = '';
        $this->urlSource = '';

        if ($resolved['is_stream_key']) {
            Notification::make()
                ->title("Terhubung ke YouTube Live ({$title})")
                ->body("Stream Key tersimpan untuk RTMP YouTube (rtmp://a.rtmp.youtube.com/live2) & Player Website otomatis dihubungkan ke Live Embed Channel ({$resolved['channel_id']}).")
                ->success()
                ->send();

            return;
        }

        if (in_array($resolved['kind'], ['youtube_video', 'youtube_live'], true)) {
            Notification::make()
                ->title("Terhubung langsung ke YouTube: {$title}")
                ->success()
                ->send();

            return;
        }

        Notification::make()->title("Ditambahkan: {$title}")->success()->send();
    }

    public function addMediaAssetClip(int $assetId): void
    {
        $playlist = $this->getCurrentPlaylist();
        $asset = MediaAsset::query()->find($assetId);
        if (! $playlist || ! $asset) {
            return;
        }

        [$startStr, $order] = $this->resolveNextStartAndOrder($playlist);
        $dur = max(10, (int) ($asset->duration_seconds ?: 300));
        $startSec = PlayoutItem::timeToSeconds($startStr);
        $endStr = self::secondsToTime($startSec + $dur);

        $itemType = match ($asset->asset_type) {
            'commercial' => 'commercial',
            'bumper' => 'bumper',
            default => 'program',
        };

        PlayoutItem::query()->create([
            'playout_playlist_id' => $playlist->id,
            'media_asset_id' => $asset->id,
            'tv_program_id' => $asset->tv_program_id,
            'title' => $asset->title,
            'item_type' => $itemType,
            'scheduled_start' => $startStr,
            'scheduled_end' => $endStr,
            'duration_seconds' => $dur,
            'sort_order' => $order,
            'status' => 'waiting',
        ]);

        Notification::make()->title("Ditambahkan: {$asset->title}")->success()->send();
    }

    public function addExistingFileClip(string $relativePath, int $durationSeconds = 240): void
    {
        $relativePath = ltrim($relativePath, '/');
        if (! preg_match('/^(playout-media|news-videos|videos)\/[A-Za-z0-9._-]+$/', $relativePath)) {
            return;
        }

        $this->addUploadedClip($relativePath, basename($relativePath), $durationSeconds);
        Notification::make()->title('File media ditambahkan ke urutan playlist!')->success()->send();
    }

    public function updateItemInline(int $itemId, string $title, string $itemType, string $durationInput): void
    {
        $playlist = $this->getCurrentPlaylist();
        if (! $playlist) {
            return;
        }

        $item = PlayoutItem::query()
            ->where('playout_playlist_id', $playlist->id)
            ->find($itemId);

        if (! $item) {
            return;
        }

        $dur = self::parseDurationInput($durationInput, (int) ($item->duration_seconds ?: 240));
        $item->update([
            'title' => trim($title) !== '' ? trim($title) : $item->title,
            'item_type' => in_array($itemType, ['program', 'commercial', 'bumper', 'breaking', 'live'], true) ? $itemType : $item->item_type,
            'duration_seconds' => $dur,
            'scheduled_end' => self::secondsToTime(PlayoutItem::timeToSeconds((string) $item->scheduled_start) + $dur),
        ]);

        $this->recalculateScheduleTimes();

        Notification::make()->title('Item diperbarui & jadwal disusun ulang!')->success()->send();
    }

    public function moveItemUp(int $itemId): void
    {
        $this->swapItemOrder($itemId, -1);
    }

    public function moveItemDown(int $itemId): void
    {
        $this->swapItemOrder($itemId, 1);
    }

    protected function swapItemOrder(int $itemId, int $direction): void
    {
        $playlist = $this->getCurrentPlaylist();
        if (! $playlist) {
            return;
        }

        $items = $playlist->items()->orderBy('sort_order')->orderBy('id')->get()->values();
        $idx = $items->search(fn (PlayoutItem $i) => $i->id === $itemId);
        if ($idx === false) {
            return;
        }

        $targetIdx = $idx + $direction;
        if ($targetIdx < 0 || $targetIdx >= $items->count()) {
            return;
        }

        $list = $items->all();
        [$list[$idx], $list[$targetIdx]] = [$list[$targetIdx], $list[$idx]];

        foreach ($list as $order => $item) {
            $item->sort_order = $order + 1;
            $item->saveQuietly();
        }

        $this->recalculateScheduleTimes();
    }

    public function deleteItem(int $itemId): void
    {
        $playlist = $this->getCurrentPlaylist();
        if (! $playlist) {
            return;
        }

        PlayoutItem::query()
            ->where('playout_playlist_id', $playlist->id)
            ->whereKey($itemId)
            ->delete();

        $items = $playlist->items()->orderBy('sort_order')->orderBy('id')->get();
        foreach ($items as $idx => $item) {
            $item->sort_order = $idx + 1;
            $item->saveQuietly();
        }

        $this->recalculateScheduleTimes();

        Notification::make()->title('Klip dihapus & urutan jam diperbarui')->info()->send();
    }

    public function applyDetectedDurationsAndRecalculate(array $durationsById = []): void
    {
        $playlist = $this->getCurrentPlaylist();
        if (! $playlist) {
            return;
        }

        foreach ($durationsById as $id => $secs) {
            $secInt = (int) round((float) $secs);
            if ($secInt >= 3) {
                PlayoutItem::query()
                    ->where('playout_playlist_id', $playlist->id)
                    ->whereKey((int) $id)
                    ->update(['duration_seconds' => $secInt]);
            }
        }

        $this->recalculateScheduleTimes();

        Notification::make()
            ->title('Semua jam tayang (Masuk–Selesai WIT) berhasil disusun berurutan sesuai durasi media!')
            ->success()
            ->send();
    }

    public function recalculateScheduleTimes(): void
    {
        $playlist = $this->getCurrentPlaylist();
        if (! $playlist) {
            return;
        }

        $items = $playlist->items()->orderBy('sort_order')->orderBy('id')->get();
        if ($items->isEmpty()) {
            return;
        }

        $cursorSec = PlayoutItem::timeToSeconds($this->startTimeAnchor ?: '14:00:00');

        foreach ($items as $idx => $item) {
            $dur = max(10, (int) ($item->duration_seconds ?: 240));
            $startStr = self::secondsToTime($cursorSec);
            $endStr = self::secondsToTime($cursorSec + $dur);

            $item->sort_order = $idx + 1;
            $item->scheduled_start = $startStr;
            $item->scheduled_end = $endStr;
            $item->duration_seconds = $dur;
            $item->saveQuietly();

            $cursorSec = ($cursorSec + $dur) % 86400;
        }
    }

    protected function isItemExpiredByWitClock(PlayoutItem $item, ?Carbon $now = null): bool
    {
        $now = $now ?? Carbon::now('Asia/Jayapura');
        $startSec = PlayoutItem::timeToSeconds((string) $item->scheduled_start);
        $endSec = filled($item->scheduled_end)
            ? PlayoutItem::timeToSeconds((string) $item->scheduled_end)
            : ($startSec + max(60, (int) ($item->duration_seconds ?: 300))) % 86400;

        $durationSec = $endSec > $startSec ? ($endSec - $startSec) : (($endSec + 86400) - $startSec);
        $nowSec = ($now->hour * 3600) + ($now->minute * 60) + $now->second;

        // If currently inside its active window, it is NOT expired
        $elapsed = ($nowSec - $startSec + 86400) % 86400;
        if ($elapsed < $durationSec) {
            return false;
        }

        $startH = intdiv($startSec, 3600);
        $startM = intdiv($startSec % 3600, 60);
        $startS = $startSec % 60;
        $nowB = (($now->hour < 5 ? $now->hour + 24 : $now->hour) * 3600) + ($now->minute * 60) + $now->second;
        $startB = (($startH < 5 ? $startH + 24 : $startH) * 3600) + ($startM * 60) + $startS;
        $endB = $startB + $durationSec;

        return $nowB >= $endB;
    }

    protected function isItemInCurrentWitWindow(PlayoutItem $item, ?Carbon $now = null): bool
    {
        $now = $now ?? Carbon::now('Asia/Jayapura');
        $startSec = PlayoutItem::timeToSeconds((string) $item->scheduled_start);
        $endSec = filled($item->scheduled_end)
            ? PlayoutItem::timeToSeconds((string) $item->scheduled_end)
            : ($startSec + max(60, (int) ($item->duration_seconds ?: 300))) % 86400;

        $durationSec = $endSec > $startSec ? ($endSec - $startSec) : (($endSec + 86400) - $startSec);
        $nowSec = ($now->hour * 3600) + ($now->minute * 60) + $now->second;
        $elapsed = ($nowSec - $startSec + 86400) % 86400;

        return $elapsed < $durationSec;
    }

    protected function scheduleItemImmediateAuto(PlayoutPlaylist $playlist, PlayoutItem $target): void
    {
        $now = Carbon::now('Asia/Jayapura');
        $nowStr = $now->format('H:i:s');
        $items = $playlist->items()->orderBy('sort_order')->orderBy('id')->get()->values();
        $targetIdx = $items->search(fn (PlayoutItem $i) => $i->id === $target->id);
        if ($targetIdx === false) {
            return;
        }

        // If cutting in immediately before the previous clip ended, end the previous clip at $nowStr so Breaking News takes over cleanly!
        $cursorSec = PlayoutItem::timeToSeconds($nowStr);
        if ($targetIdx > 0) {
            $prev = $items[$targetIdx - 1];
            $prevStartSec = PlayoutItem::timeToSeconds((string) $prev->scheduled_start);
            $prevEndSec = filled($prev->scheduled_end)
                ? PlayoutItem::timeToSeconds((string) $prev->scheduled_end)
                : ($prevStartSec + max(60, (int) ($prev->duration_seconds ?: 180))) % 86400;
            $prevDur = $prevEndSec > $prevStartSec ? ($prevEndSec - $prevStartSec) : (($prevEndSec + 86400) - $prevStartSec);
            $prevElapsed = ($cursorSec - $prevStartSec + 86400) % 86400;
            if ($prevElapsed > 0 && $prevElapsed < $prevDur) {
                $prev->scheduled_end = $nowStr;
                $prev->duration_seconds = $prevElapsed;
                $prev->saveQuietly();
            }
        }

        // Shift target to start RIGHT NOW and chain all subsequent items sequentially so AUTO clock plays it immediately
        for ($i = $targetIdx; $i < $items->count(); $i++) {
            $row = $items[$i];
            $dur = max(10, (int) ($row->duration_seconds ?: 180));
            $row->scheduled_start = self::secondsToTime($cursorSec);
            $row->scheduled_end = self::secondsToTime($cursorSec + $dur);
            $row->duration_seconds = $dur;
            $row->saveQuietly();
            $cursorSec = ($cursorSec + $dur) % 86400;
        }

        if (! $playlist->is_active) {
            $playlist->update(['is_active' => true]);
            $this->playlistActive = true;
        }

        BroadcastSetting::setValue('playout_mode', 'AUTO', 'playout');
        BroadcastSetting::setValue('playout_status', 'PLAY', 'playout');
        BroadcastSetting::setValue('emergency_live', '0', 'playout');
        $playlist->update(['mode' => 'auto', 'status' => 'playing']);
        $this->playlistMode = 'auto';

        // Trigger immediate WIT sync
        app(BroadcastScheduleService::class)->getLiveStatus($now);
    }

    public function playItemNow(int $itemId): void
    {
        $playlist = $this->getCurrentPlaylist();
        if (! $playlist) {
            return;
        }

        $item = PlayoutItem::query()
            ->where('playout_playlist_id', $playlist->id)
            ->find($itemId);

        if (! $item) {
            return;
        }

        $now = Carbon::now('Asia/Jayapura');
        $startLabel = substr((string) $item->scheduled_start, 0, 5);
        $endLabel = substr((string) ($item->scheduled_end ?: $item->scheduled_start), 0, 5);

        if ($this->isItemExpiredByWitClock($item, $now)) {
            Notification::make()
                ->title('Tidak dapat diputar — Sudah melewati jam tayang')
                ->body("\"{$item->title}\" ({$startLabel}–{$endLabel} WIT) sudah lewat. Siaran otomatis mengikuti jadwal jam WIT saat ini.")
                ->danger()
                ->send();

            return;
        }

        if (! $this->isItemInCurrentWitWindow($item, $now)) {
            Notification::make()
                ->title('Menunggu Jam Tayang')
                ->body("\"{$item->title}\" akan diputar otomatis tepat pukul {$startLabel} WIT sesuai jadwal.")
                ->warning()
                ->send();

            return;
        }

        if (! $playlist->is_active) {
            $playlist->update(['is_active' => true]);
            $this->playlistActive = true;
        }

        BroadcastSetting::setValue('playout_mode', 'AUTO', 'playout');
        BroadcastSetting::setValue('playout_status', 'PLAY', 'playout');
        BroadcastSetting::setValue('emergency_live', '0', 'playout');
        $playlist->update(['mode' => 'auto', 'status' => 'playing']);
        $this->playlistMode = 'auto';

        app(BroadcastScheduleService::class)->getLiveStatus($now);

        Notification::make()
            ->title("ON AIR sesuai jadwal WIT: {$item->title}")
            ->success()
            ->send();
    }

    public function transportPlay(): void
    {
        $playlist = $this->getCurrentPlaylist();
        if ($playlist && ! $playlist->is_active) {
            $playlist->update(['is_active' => true]);
            $this->playlistActive = true;
        }

        BroadcastSetting::setValue('playout_mode', 'AUTO', 'playout');
        BroadcastSetting::setValue('playout_status', 'PLAY', 'playout');
        BroadcastSetting::setValue('emergency_live', '0', 'playout');
        $playlist?->update(['mode' => 'auto', 'status' => 'playing']);
        $this->playlistMode = 'auto';

        app(BroadcastScheduleService::class)->getLiveStatus();

        Notification::make()
            ->title('Playout: PLAY (AUTO — Sesuai Jam WIT)')
            ->body('Siaran otomatis memutar acara sesuai waktu WIT sekarang.')
            ->success()
            ->send();
    }

    public function transportPause(): void
    {
        BroadcastSetting::setValue('playout_status', 'PAUSED', 'playout');
        $this->getCurrentPlaylist()?->update(['status' => 'paused']);

        Notification::make()->title('Playout: PAUSED')->warning()->send();
    }

    public function transportNext(): void
    {
        // Re-sync strictly to current WIT clock so schedule stays accurate
        $this->transportPlay();
    }

    public function transportToggleMode(): void
    {
        $next = $this->playlistMode === 'auto' ? 'manual' : 'auto';
        $this->playlistMode = $next;
        BroadcastSetting::setValue('playout_mode', strtoupper($next), 'playout');
        $this->getCurrentPlaylist()?->update(['mode' => $next]);

        BroadcastLog::query()->create([
            'event_type' => 'manual_override',
            'program_name' => 'Playout Client',
            'mode' => strtoupper($next),
            'status' => 'OK',
            'operator_name' => auth()->user()?->name ?? 'Operator MCR',
            'message' => 'Mode Playout diubah ke ' . strtoupper($next) . ' dari Playout Client.',
            'logged_at' => Carbon::now('Asia/Jayapura'),
        ]);

        Notification::make()->title('Mode Playout: ' . strtoupper($next))->info()->send();
    }

    protected function getUploadedServerFiles(): array
    {
        $files = [];
        foreach (['playout-media', 'news-videos', 'videos'] as $dir) {
            $absDir = storage_path('app/public/' . $dir);
            if (! is_dir($absDir)) {
                continue;
            }
            foreach (File::files($absDir) as $file) {
                $name = $file->getFilename();
                if (str_starts_with($name, '.')) {
                    continue;
                }
                $ext = strtolower($file->getExtension());
                if (! in_array($ext, ['mp4', 'webm', 'mov', 'mkv', 'ogv', 'm4v', 'mp3', 'wav', 'm4a', 'aac', 'ogg'], true)) {
                    continue;
                }
                $files[] = [
                    'path' => $dir . '/' . $name,
                    'url' => '/storage/' . $dir . '/' . $name,
                    'name' => $name,
                    'title' => $this->prettifyFilename($name),
                    'ext' => strtoupper($ext),
                    'is_audio' => in_array($ext, ['mp3', 'wav', 'm4a', 'aac', 'ogg'], true),
                    'size_mb' => round($file->getSize() / 1048576, 2),
                    'mtime' => $file->getMTime(),
                ];
            }
        }

        usort($files, fn ($a, $b) => $b['mtime'] <=> $a['mtime']);

        if (trim($this->librarySearch) !== '') {
            $needle = strtolower(trim($this->librarySearch));
            $files = array_values(array_filter($files, fn ($f) => str_contains(strtolower($f['name'] . ' ' . $f['title']), $needle)));
        }

        return array_slice($files, 0, 50);
    }

    public function getViewData(): array
    {
        $service = app(BroadcastScheduleService::class);
        $live = $service->getLiveStatus();
        $playlists = PlayoutPlaylist::query()
            ->withCount('items')
            ->orderByDesc('is_active')
            ->orderByDesc('broadcast_date')
            ->orderByDesc('id')
            ->get();

        $playlist = $this->getCurrentPlaylist();
        $items = $playlist ? $playlist->items()->with(['mediaAsset', 'tvProgram'])->orderBy('sort_order')->orderBy('id')->get() : collect();

        $mediaAssets = MediaAsset::query()
            ->when(trim($this->librarySearch) !== '', fn ($q) => $q->where('title', 'like', '%' . trim($this->librarySearch) . '%'))
            ->orderByDesc('id')
            ->limit(30)
            ->get();

        $totalDurationSeconds = (int) $items->sum('duration_seconds');

        $lastHeartbeat = BroadcastSetting::getValue('vps_last_heartbeat');
        $encoderOnline = false;
        if ($lastHeartbeat) {
            try {
                $encoderOnline = Carbon::parse($lastHeartbeat)->diffInSeconds(Carbon::now('Asia/Jayapura')) <= 120;
            } catch (\Throwable) {
                $encoderOnline = false;
            }
        }

        $now = Carbon::now('Asia/Jayapura');
        $itemLocks = [];
        foreach ($items as $row) {
            if ($this->isItemInCurrentWitWindow($row, $now)) {
                $itemLocks[$row->id] = 'active';
            } elseif ($this->isItemExpiredByWitClock($row, $now)) {
                $itemLocks[$row->id] = 'expired';
            } else {
                $itemLocks[$row->id] = 'upcoming';
            }
        }

        return [
            'live' => $live,
            'playlists' => $playlists,
            'playlist' => $playlist,
            'items' => $items,
            'itemLocks' => $itemLocks,
            'mediaAssets' => $mediaAssets,
            'uploadedFiles' => $this->getUploadedServerFiles(),
            'totalDurationSeconds' => $totalDurationSeconds,
            'currentPlayoutItem' => $live['current_playout_item'] ?? null,
            'encoderOnline' => $encoderOnline,
            'lastHeartbeat' => $lastHeartbeat,
        ];
    }
}
