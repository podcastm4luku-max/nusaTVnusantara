<?php

namespace App\Services;

use App\Models\BroadcastSchedule;
use App\Models\BroadcastSetting;
use App\Models\PlayoutItem;
use App\Models\PlayoutPlaylist;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class BroadcastScheduleService
{
    public const TIMEZONE = 'Asia/Jayapura';

    public function nowWit(): Carbon
    {
        return Carbon::now(self::TIMEZONE);
    }

    public function getTodayDayKey(?Carbon $now = null): string
    {
        $now = $now ?? $this->nowWit();
        return strtolower($now->englishDayOfWeek);
    }

    public function getScheduleForDay(string $dayKey = 'daily'): Collection
    {
        $regular = BroadcastSchedule::query()
            ->with('tvProgram')
            ->where('is_active', true)
            ->where('day_of_week', 'daily')
            ->orderBy('start_time')
            ->get();

        if ($dayKey === 'daily') {
            return $this->sortBroadcastDay($regular);
        }

        $specials = BroadcastSchedule::query()
            ->with('tvProgram')
            ->where('is_active', true)
            ->where('day_of_week', $dayKey)
            ->orderBy('start_time')
            ->get();

        $merged = $regular->map(function (BroadcastSchedule $slot) use ($specials) {
            $override = $specials->first(fn (BroadcastSchedule $s) => substr((string) $s->start_time, 0, 5) === substr((string) $slot->start_time, 0, 5));
            return $override ?? $slot;
        });

        foreach ($specials as $special) {
            $exists = $merged->contains(fn (BroadcastSchedule $s) => $s->id === $special->id);
            if (! $exists) {
                $merged->push($special);
            }
        }

        return $this->sortBroadcastDay($merged);
    }

    protected function sortBroadcastDay(Collection $slots): Collection
    {
        return $slots->sortBy(function (BroadcastSchedule $slot) {
            $hour = (int) substr((string) $slot->start_time, 0, 2);
            $minute = (int) substr((string) $slot->start_time, 3, 2);
            $broadcastHour = $hour < 5 ? $hour + 24 : $hour;
            return ($broadcastHour * 60) + $minute;
        })->values();
    }

    protected function buildScheduleRowFromPlayoutItem(PlayoutItem $item, ?string $resolvedEnd = null): object
    {
        $start = substr((string) $item->scheduled_start, 0, 5);
        $endRaw = $resolvedEnd ?: $item->scheduled_end;
        $end = $endRaw
            ? substr((string) $endRaw, 0, 5)
            : Carbon::createFromFormat('H:i', $start ?: '00:00')->addSeconds(max(60, (int) ($item->duration_seconds ?: 3600)))->format('H:i');

        return (object) [
            'id' => $item->id,
            'program_name' => $item->title,
            'start_time' => $item->scheduled_start,
            'end_time' => $endRaw ?: ($end . ':00'),
            'time_range_label' => str_replace(':', '.', $start) . '–' . str_replace(':', '.', $end) . ' WIT',
            'episode_title' => $item->item_type !== 'program' ? strtoupper($item->item_type) : null,
            'notes' => $item->tvProgram?->tagline ?: ($item->mediaAsset?->notes ?: 'Siaran otomatis NUSA TV Indonesia sesuai rundown Control Room.'),
            'tvProgram' => $item->tvProgram,
            'tv_program_id' => $item->tv_program_id,
            'is_special' => $item->item_type !== 'program',
            'item_type' => $item->item_type,
            'has_video' => $item->has_video,
            'video_url' => $item->playable_video_url,
            'video_type' => $item->playable_video_type,
            'video_label' => $item->video_label,
        ];
    }

    /**
     * Evaluate active PlayoutPlaylist against current WIT time (or MANUAL status)
     * and return exact on-air item, next item, elapsed/remaining seconds, and rundown rows.
     */
    protected function evaluatePlayoutPlaylist(PlayoutPlaylist $playlist, Carbon $now, string $playoutMode): array
    {
        $items = $playlist->items->values();
        $count = $items->count();
        $nowSec = ($now->hour * 3600) + ($now->minute * 60) + $now->second;
        $nowBroadcastSec = (($now->hour < 5 ? $now->hour + 24 : $now->hour) * 3600) + ($now->minute * 60) + $now->second;

        $meta = [];
        // Detect if multiple items share the exact same scheduled_start & scheduled_end (e.g. 6 songs all in 14:00-16:00)
        $slotGroups = [];
        for ($i = 0; $i < $count; $i++) {
            $key = PlayoutItem::normalizeTimeString((string) $items[$i]->scheduled_start) . '|' . PlayoutItem::normalizeTimeString((string) ($items[$i]->scheduled_end ?? ''));
            $slotGroups[$key][] = $i;
        }

        for ($i = 0; $i < $count; $i++) {
            /** @var PlayoutItem $item */
            $item = $items[$i];
            $startSec = PlayoutItem::timeToSeconds((string) $item->scheduled_start);

            if (filled($item->scheduled_end)) {
                $endRaw = (string) $item->scheduled_end;
                $endSec = PlayoutItem::timeToSeconds($endRaw);
            } elseif ($i + 1 < $count && filled($items[$i + 1]->scheduled_start)) {
                $endRaw = (string) $items[$i + 1]->scheduled_start;
                $endSec = PlayoutItem::timeToSeconds($endRaw);
            } else {
                $durFallback = max(60, (int) ($item->duration_seconds ?: 3600));
                $endSec = ($startSec + $durFallback) % 86400;
                $endRaw = sprintf('%02d:%02d:%02d', intdiv($endSec, 3600), intdiv($endSec % 3600, 60), $endSec % 60);
            }

            $durationSec = $endSec > $startSec ? ($endSec - $startSec) : (($endSec + 86400) - $startSec);
            if ($durationSec <= 0) {
                $durationSec = max(60, (int) ($item->duration_seconds ?: 3600));
            }

            // If multiple clips were placed into the identical start-end block, auto-slice sequentially so every clip plays!
            $slotKey = PlayoutItem::normalizeTimeString((string) $item->scheduled_start) . '|' . PlayoutItem::normalizeTimeString((string) ($item->scheduled_end ?? ''));
            $groupIndices = $slotGroups[$slotKey] ?? [$i];
            if (count($groupIndices) > 1) {
                $posInGroup = array_search($i, $groupIndices, true) ?: 0;
                $sliceDur = max(60, (int) floor($durationSec / count($groupIndices)));
                $startSec = ($startSec + ($posInGroup * $sliceDur)) % 86400;
                $durationSec = $sliceDur;
                $endSec = ($startSec + $durationSec) % 86400;
                $endRaw = sprintf('%02d:%02d:%02d', intdiv($endSec, 3600), intdiv($endSec % 3600, 60), $endSec % 60);
            }

            $startH = intdiv($startSec, 3600);
            $startM = intdiv($startSec % 3600, 60);
            $startS = $startSec % 60;
            $startBroadcastSec = (($startH < 5 ? $startH + 24 : $startH) * 3600) + ($startM * 60) + $startS;
            $endBroadcastSec = $startBroadcastSec + $durationSec;

            $meta[$i] = [
                'item' => $item,
                'start_sec' => $startSec,
                'end_sec' => $endSec,
                'end_raw' => $endRaw,
                'duration_sec' => $durationSec,
                'start_bsec' => $startBroadcastSec,
                'end_bsec' => $endBroadcastSec,
                'status' => 'waiting',
                'elapsed_sec' => 0,
                'remaining_sec' => $durationSec,
                'starts_in_sec' => ($startSec - $nowSec + 86400) % 86400,
            ];
        }

        $onAirIdx = null;
        $nextIdx = null;

        if ($playoutMode === 'MANUAL') {
            foreach ($meta as $idx => &$m) {
                $item = $m['item'];
                $m['status'] = match ($item->status) {
                    'playing' => 'on_air',
                    'next' => 'next',
                    'completed', 'skipped' => 'completed',
                    default => 'waiting',
                };
                if ($m['status'] === 'on_air' && $onAirIdx === null) {
                    $onAirIdx = $idx;
                    $elapsed = $item->actual_started_at
                        ? max(0, (int) $item->actual_started_at->diffInSeconds($now, false))
                        : 0;
                    $m['elapsed_sec'] = $elapsed;
                    $m['remaining_sec'] = max(0, $m['duration_sec'] - $elapsed);
                } elseif ($m['status'] === 'next' && $nextIdx === null) {
                    $nextIdx = $idx;
                }
            }
            unset($m);
        } else {
            // AUTO mode: exact WIT schedule window check (accurate to the second, supports midnight crossover)
            foreach ($meta as $idx => &$m) {
                $elapsed = ($nowSec - $m['start_sec'] + 86400) % 86400;
                if ($onAirIdx === null && $elapsed < $m['duration_sec']) {
                    $m['status'] = 'on_air';
                    $m['elapsed_sec'] = $elapsed;
                    $m['remaining_sec'] = max(0, $m['duration_sec'] - $elapsed);
                    $onAirIdx = $idx;
                } elseif ($nowBroadcastSec >= $m['end_bsec']) {
                    $m['status'] = 'completed';
                } else {
                    $m['status'] = 'waiting';
                }
            }
            unset($m);

            // Continuous Loop: if past the end of a short playlist and Loop 24 Jam is ON, wrap seamlessly!
            if ($onAirIdx === null && $playlist->is_loop && $count > 0) {
                $firstStartSec = $meta[0]['start_sec'];
                $totalCycleSec = array_sum(array_column($meta, 'duration_sec'));
                $isPastFirstStartToday = $nowSec >= $firstStartSec;
                $isOlderBroadcastDate = $playlist->broadcast_date && $playlist->broadcast_date->lt($now->copy()->startOfDay());

                if ($totalCycleSec > 0 && ($isPastFirstStartToday || $isOlderBroadcastDate)) {
                    $elapsedSinceStart = ($nowSec - $firstStartSec + 86400) % 86400;
                    $cycleOffset = $elapsedSinceStart % $totalCycleSec;
                    $cursor = 0;

                    foreach ($meta as $idx => &$m) {
                        $clipEnd = $cursor + $m['duration_sec'];
                        if ($onAirIdx === null && $cycleOffset >= $cursor && $cycleOffset < $clipEnd) {
                            $m['status'] = 'on_air';
                            $m['elapsed_sec'] = $cycleOffset - $cursor;
                            $m['remaining_sec'] = max(1, $clipEnd - $cycleOffset);
                            $onAirIdx = $idx;
                        } elseif ($onAirIdx === null) {
                            $m['status'] = 'completed';
                        } else {
                            $m['status'] = 'waiting';
                        }
                        $cursor = $clipEnd;
                    }
                    unset($m);
                }
            }

            if ($onAirIdx !== null) {
                // Next item is the following item in order (or wrap if loop enabled)
                if ($onAirIdx + 1 < $count) {
                    $nextIdx = $onAirIdx + 1;
                } elseif ($playlist->is_loop && $count > 1) {
                    $nextIdx = 0;
                }
                if ($nextIdx !== null) {
                    $meta[$nextIdx]['starts_in_sec'] = $meta[$onAirIdx]['remaining_sec'];
                }
            } elseif ($count > 0) {
                // Find nearest upcoming item by starts_in_sec
                $bestWait = PHP_INT_MAX;
                foreach ($meta as $idx => $m) {
                    if ($m['starts_in_sec'] > 0 && $m['starts_in_sec'] < $bestWait) {
                        $bestWait = $m['starts_in_sec'];
                        $nextIdx = $idx;
                    }
                }
                if ($nextIdx === null) {
                    $nextIdx = 0;
                }
            }

            if ($nextIdx !== null && $nextIdx !== $onAirIdx) {
                $meta[$nextIdx]['status'] = 'next';
            }

            // Persist synchronized statuses quietly to playout_items table
            foreach ($meta as $m) {
                $desiredDb = match ($m['status']) {
                    'on_air' => 'playing',
                    'next' => 'next',
                    'completed' => 'completed',
                    default => 'waiting',
                };
                if ($m['item']->status !== $desiredDb) {
                    $m['item']->status = $desiredDb;
                    if ($desiredDb === 'playing' && ! $m['item']->actual_started_at) {
                        $m['item']->actual_started_at = $now;
                    }
                    $m['item']->saveQuietly();
                }
            }
        }

        $annotated = collect();
        $onAirSlot = null;
        $nextUpSlot = null;
        $currentPlayoutItem = null;
        $nextPlayoutItem = null;

        foreach ($meta as $idx => $m) {
            /** @var PlayoutItem $item */
            $item = $m['item'];
            $slotObj = $this->buildScheduleRowFromPlayoutItem($item, $m['end_raw']);

            $payload = [
                'id' => $item->id,
                'title' => $item->title,
                'item_type' => $item->item_type,
                'scheduled_start' => $item->scheduled_start,
                'scheduled_end' => $m['end_raw'],
                'time_range' => $slotObj->time_range_label,
                'duration_seconds' => $m['duration_sec'],
                'elapsed_seconds' => $m['elapsed_sec'],
                'remaining_seconds' => $m['remaining_sec'],
                'starts_in_seconds' => $m['starts_in_sec'],
                'video_url' => $item->playable_video_url,
                'video_type' => $item->playable_video_type,
                'has_video' => $item->has_video,
                'video_label' => $item->video_label,
                'is_loop' => (bool) $playlist->is_loop,
            ];

            if ($idx === $onAirIdx) {
                $onAirSlot = $slotObj;
                $currentPlayoutItem = $payload;
            }
            if ($idx === $nextIdx) {
                $nextUpSlot = $slotObj;
                $nextPlayoutItem = $payload;
            }

            $annotated->push([
                'slot' => $slotObj,
                'status' => $m['status'],
                'start_bm' => intdiv($m['start_bsec'], 60),
                'end_bm' => intdiv($m['end_bsec'], 60),
                'playout_item' => $payload,
            ]);
        }

        return [
            'on_air' => $onAirSlot,
            'next_up' => $nextUpSlot,
            'schedule' => $annotated,
            'current_playout_item' => $currentPlayoutItem,
            'next_playout_item' => $nextPlayoutItem,
        ];
    }

    /**
     * Unified live broadcast status synchronized between Admin Control Room (Playout) and 24-Hour WIT Schedule.
     */
    public function getLiveStatus(?Carbon $now = null): array
    {
        $now = $now ?? $this->nowWit();
        $dayKey = $this->getTodayDayKey($now);

        $emergencyLive = BroadcastSetting::getValue('emergency_live', '0') === '1';
        $playoutStatus = BroadcastSetting::getValue('playout_status', 'PLAY');
        $playoutMode = strtoupper((string) BroadcastSetting::getValue('playout_mode', 'AUTO'));
        $playoutLoop = BroadcastSetting::getValue('playout_loop', '1') === '1';
        $liveUrl = BroadcastSetting::getValue('live_stream_url', 'https://www.youtube.com/@detikambon-q8l/streams');

        $activePlaylist = $this->getActivePlayoutPlaylist();
        $playoutEval = ($activePlaylist && $activePlaylist->items->isNotEmpty())
            ? $this->evaluatePlayoutPlaylist($activePlaylist, $now, $playoutMode)
            : null;

        // Compute fallback 24-hour BroadcastSchedule table for EPG / days without playlist coverage
        $schedule = $this->getScheduleForDay($dayKey);
        $currentMinutes = ($now->hour * 60) + $now->minute;
        $currentBroadcastMinutes = $now->hour < 5 ? ($now->hour + 24) * 60 + $now->minute : $currentMinutes;

        $fallbackOnAir = null;
        $fallbackNextUp = null;
        $fallbackAnnotated = collect();

        foreach ($schedule as $slot) {
            $startH = (int) substr((string) $slot->start_time, 0, 2);
            $startM = (int) substr((string) $slot->start_time, 3, 2);
            $endH = (int) substr((string) $slot->end_time, 0, 2);
            $endM = (int) substr((string) $slot->end_time, 3, 2);

            $startBm = ($startH < 5 ? $startH + 24 : $startH) * 60 + $startM;
            $endBm = ($endH <= 5 ? $endH + 24 : $endH) * 60 + $endM;
            if ($endBm <= $startBm) {
                $endBm += 60;
            }

            $status = 'waiting';
            if ($currentBroadcastMinutes >= $startBm && $currentBroadcastMinutes < $endBm) {
                $status = 'on_air';
                $fallbackOnAir = $slot;
            } elseif ($currentBroadcastMinutes >= $endBm) {
                $status = 'completed';
            }

            $fallbackAnnotated->push([
                'slot' => $slot,
                'status' => $status,
                'start_bm' => $startBm,
                'end_bm' => $endBm,
            ]);
        }

        $onAirIndex = $fallbackAnnotated->search(fn ($row) => $row['status'] === 'on_air');
        if ($onAirIndex !== false) {
            $nextIndex = ($onAirIndex + 1) % max(1, $fallbackAnnotated->count());
            if ($fallbackAnnotated->has($nextIndex)) {
                $row = $fallbackAnnotated->get($nextIndex);
                $row['status'] = 'next';
                $fallbackAnnotated->put($nextIndex, $row);
                $fallbackNextUp = $row['slot'];
            }
        } elseif ($fallbackAnnotated->isNotEmpty()) {
            $firstWaiting = $fallbackAnnotated->search(fn ($row) => $row['status'] === 'waiting');
            if ($firstWaiting !== false) {
                $row = $fallbackAnnotated->get($firstWaiting);
                $row['status'] = 'next';
                $fallbackAnnotated->put($firstWaiting, $row);
                $fallbackNextUp = $row['slot'];
            }
        }

        if ($playoutEval !== null) {
            return [
                'now_wit' => $now,
                'day_key' => $dayKey,
                'on_air' => $playoutEval['on_air'] ?? $fallbackOnAir,
                'next_up' => $playoutEval['next_up'] ?? $fallbackNextUp,
                'schedule' => $playoutEval['schedule'],
                'broadcast_schedule' => $fallbackAnnotated,
                'active_playlist' => $activePlaylist,
                'current_playout_item' => $playoutEval['current_playout_item'],
                'next_playout_item' => $playoutEval['next_playout_item'],
                'emergency_live' => $emergencyLive,
                'playout_status' => $emergencyLive ? 'EMERGENCY LIVE' : $playoutStatus,
                'playout_mode' => $playoutMode,
                'playout_loop' => $playoutLoop,
                'live_url' => $liveUrl,
            ];
        }

        return [
            'now_wit' => $now,
            'day_key' => $dayKey,
            'on_air' => $fallbackOnAir,
            'next_up' => $fallbackNextUp,
            'schedule' => $fallbackAnnotated,
            'broadcast_schedule' => $fallbackAnnotated,
            'active_playlist' => $activePlaylist,
            'current_playout_item' => null,
            'next_playout_item' => null,
            'emergency_live' => $emergencyLive,
            'playout_status' => $emergencyLive ? 'EMERGENCY LIVE' : $playoutStatus,
            'playout_mode' => $playoutMode,
            'playout_loop' => $playoutLoop,
            'live_url' => $liveUrl,
        ];
    }

    public function getActivePlayoutPlaylist(): ?PlayoutPlaylist
    {
        return PlayoutPlaylist::query()
            ->with(['items.mediaAsset', 'items.tvProgram'])
            ->where('is_active', true)
            ->orderByDesc('broadcast_date')
            ->orderByDesc('id')
            ->first();
    }

    public function getSpecialProgramsByDay(): Collection
    {
        return BroadcastSchedule::query()
            ->with('tvProgram')
            ->where('is_active', true)
            ->where('is_special', true)
            ->where('day_of_week', '!=', 'daily')
            ->get()
            ->sortBy(function (BroadcastSchedule $slot) {
                $order = ['monday' => 1, 'tuesday' => 2, 'wednesday' => 3, 'thursday' => 4, 'friday' => 5, 'saturday' => 6, 'sunday' => 7];
                return $order[$slot->day_of_week] ?? 99;
            })
            ->values();
    }
}
