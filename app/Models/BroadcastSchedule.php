<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BroadcastSchedule extends Model
{
    protected $fillable = [
        'tv_program_id',
        'program_name',
        'day_of_week',
        'start_time',
        'end_time',
        'is_special',
        'episode_title',
        'notes',
        'is_active',
    ];

    protected $casts = [
        'is_special' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function tvProgram(): BelongsTo
    {
        return $this->belongsTo(TvProgram::class);
    }

    public function getTimeRangeLabelAttribute(): string
    {
        $start = substr((string) $this->start_time, 0, 5);
        $end = substr((string) $this->end_time, 0, 5);
        return str_replace(':', '.', $start) . '–' . str_replace(':', '.', $end) . ' WIT';
    }

    public static function dayLabels(): array
    {
        return [
            'daily' => 'Senin – Minggu (Reguler)',
            'monday' => 'Senin',
            'tuesday' => 'Selasa',
            'wednesday' => 'Rabu',
            'thursday' => 'Kamis',
            'friday' => 'Jumat',
            'saturday' => 'Sabtu',
            'sunday' => 'Minggu',
        ];
    }
}
