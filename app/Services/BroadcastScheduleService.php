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

    protected function buildScheduleRowFromPlayoutItem(PlayoutItem $item): object
    {
        $start = substr((string) $item->scheduled_start, 0, 5);
        $end = $item->scheduled_end
            ? substr((string) $item->scheduled_end, 0, 5)
            : Carbon::createFromFormat('H:i', $start ?: '00:00')->addSeconds((int) $item->duration_seconds)->format('H:i');

        return (object) [
            'id' => $item->id,
            'program_name' => $item->title,
            'start_time' => $item->scheduled_start,
            'end_time' => $item->scheduled_end,
            'time_range_label' => str_replace(':', '.', $start) . '–' . str_replace(':', '.', $end) . ' WIT',
            'episode_title' => $item->item_type !== 'program' ? strtoupper($item->item_type) : null,
            'notes' => $item->tvProgram?->tagline ?: ($item->mediaAsset?->notes ?: 'Siaran otomatis NUSA TV Indonesia sesuai rundown Control Room.'),
            'tvProgram' => $item->tvProgram,
            'is_special' => $item->item_type !== 'program',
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
        $liveUrl = BroadcastSetting::getValue('live_stream_url', 'https://www.youtube.com/@detikambon-q8l/streams');

        // If Admin switched Control Room to MANUAL mode and has an active Playlist, follow Admin's Playout Rundown directly!
        $activePlaylist = $this->getActivePlayoutPlaylist();
        if ($playoutMode === 'MANUAL' && $activePlaylist && $activePlaylist->items->isNotEmpty()) {
            $annotated = collect();
            $onAir = null;
            $nextUp = null;

            foreach ($activePlaylist->items as $item) {
                $slotObj = $this->buildScheduleRowFromPlayoutItem($item);
                $status = match ($item->status) {
                    'playing' => 'on_air',
                    'next' => 'next',
                    'completed', 'skipped' => 'completed',
                    default => 'waiting',
                };
                if ($status === 'on_air') {
                    $onAir = $slotObj;
                } elseif ($status === 'next' && ! $nextUp) {
                    $nextUp = $slotObj;
                }

                $annotated->push([
                    'slot' => $slotObj,
                    'status' => $status,
                    'start_bm' => 0,
                    'end_bm' => 0,
                ]);
            }

            return [
                'now_wit' => $now,
                'day_key' => $dayKey,
                'on_air' => $onAir,
                'next_up' => $nextUp,
                'schedule' => $annotated,
                'emergency_live' => $emergencyLive,
                'playout_status' => $emergencyLive ? 'EMERGENCY LIVE' : $playoutStatus,
                'playout_mode' => $playoutMode,
                'live_url' => $liveUrl,
            ];
        }

        // AUTO mode: compute exact WIT slot from Admin's BroadcastSchedule table
        $schedule = $this->getScheduleForDay($dayKey);
        $currentMinutes = ($now->hour * 60) + $now->minute;
        $currentBroadcastMinutes = $now->hour < 5 ? ($now->hour + 24) * 60 + $now->minute : $currentMinutes;

        $onAir = null;
        $nextUp = null;
        $annotated = collect();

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
                $onAir = $slot;
            } elseif ($currentBroadcastMinutes >= $endBm) {
                $status = 'completed';
            }

            $annotated->push([
                'slot' => $slot,
                'status' => $status,
                'start_bm' => $startBm,
                'end_bm' => $endBm,
            ]);
        }

        $onAirIndex = $annotated->search(fn ($row) => $row['status'] === 'on_air');
        if ($onAirIndex !== false) {
            $nextIndex = ($onAirIndex + 1) % max(1, $annotated->count());
            if ($annotated->has($nextIndex)) {
                $row = $annotated->get($nextIndex);
                $row['status'] = 'next';
                $annotated->put($nextIndex, $row);
                $nextUp = $row['slot'];
            }
        } elseif ($annotated->isNotEmpty()) {
            $firstWaiting = $annotated->search(fn ($row) => $row['status'] === 'waiting');
            if ($firstWaiting !== false) {
                $row = $annotated->get($firstWaiting);
                $row['status'] = 'next';
                $annotated->put($firstWaiting, $row);
                $nextUp = $row['slot'];
            }
        }

        // Keep active PlayoutPlaylist item statuses synchronized with current WIT time when in AUTO mode
        if ($activePlaylist && $onAir && $playoutMode === 'AUTO') {
            $this->syncPlayoutItemsWithTime($activePlaylist, $currentBroadcastMinutes);
        }

        return [
            'now_wit' => $now,
            'day_key' => $dayKey,
            'on_air' => $onAir,
            'next_up' => $nextUp,
            'schedule' => $annotated,
            'emergency_live' => $emergencyLive,
            'playout_status' => $emergencyLive ? 'EMERGENCY LIVE' : $playoutStatus,
            'playout_mode' => $playoutMode,
            'live_url' => $liveUrl,
        ];
    }

    protected function syncPlayoutItemsWithTime(PlayoutPlaylist $playlist, int $currentBroadcastMinutes): void
    {
        $items = $playlist->items;
        if ($items->isEmpty()) {
            return;
        }

        $playingId = null;
        $nextId = null;
        $statuses = [];

        foreach ($items as $item) {
            $startH = (int) substr((string) $item->scheduled_start, 0, 2);
            $startM = (int) substr((string) $item->scheduled_start, 3, 2);
            $endStr = $item->scheduled_end ?: '00:00:00';
            $endH = (int) substr((string) $endStr, 0, 2);
            $endM = (int) substr((string) $endStr, 3, 2);

            $startBm = ($startH < 5 ? $startH + 24 : $startH) * 60 + $startM;
            $endBm = ($endH <= 5 ? $endH + 24 : $endH) * 60 + $endM;
            if ($endBm <= $startBm) {
                $endBm += 60;
            }

            if ($currentBroadcastMinutes >= $startBm && $currentBroadcastMinutes < $endBm) {
                $statuses[$item->id] = 'playing';
                $playingId = $item->id;
            } elseif ($currentBroadcastMinutes >= $endBm) {
                $statuses[$item->id] = 'completed';
            } else {
                $statuses[$item->id] = 'waiting';
            }
        }

        if ($playingId !== null) {
            $found = false;
            foreach ($items as $item) {
                if ($found && $statuses[$item->id] === 'waiting') {
                    $statuses[$item->id] = 'next';
                    $nextId = $item->id;
                    break;
                }
                if ($item->id === $playingId) {
                    $found = true;
                }
            }
        }

        foreach ($items as $item) {
            $desired = $statuses[$item->id] ?? 'waiting';
            if ($item->status !== $desired) {
                $item->status = $desired;
                $item->saveQuietly();
            }
        }
    }

    public function getActivePlayoutPlaylist(): ?PlayoutPlaylist
    {
        return PlayoutPlaylist::query()
            ->with(['items.mediaAsset', 'items.tvProgram'])
            ->where('is_active', true)
            ->orderByDesc('broadcast_date')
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
