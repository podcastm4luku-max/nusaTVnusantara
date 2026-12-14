<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RedaksiContact extends Model
{
    protected $fillable = [
        'section_badge',
        'page_title',
        'page_description',
        'studio_title',
        'studio_address',
        'redaksi_email',
        'redaksi_phone',
        'redaksi_whatsapp',
        'broadcast_hours',
        'crew_members',
        'is_active',
    ];

    protected $casts = [
        'crew_members' => 'array',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saved(function (RedaksiContact $contact) {
            if ($contact->is_active) {
                BroadcastSetting::setValue('studio_address', $contact->studio_address, 'contact');
                BroadcastSetting::setValue('redaksi_email', $contact->redaksi_email, 'contact');
                BroadcastSetting::setValue('redaksi_phone', (string) $contact->redaksi_phone, 'contact');
                BroadcastSetting::setValue('redaksi_whatsapp', (string) $contact->redaksi_whatsapp, 'contact');
            }
        });
    }

    public static function activeInfo(): ?self
    {
        return static::query()
            ->where('is_active', true)
            ->latest('id')
            ->first();
    }

    public function getCrewListAttribute(): array
    {
        $raw = is_array($this->crew_members) ? $this->crew_members : [];

        return collect($raw)
            ->filter(fn ($item) => is_array($item) && filled($item['name'] ?? null))
            ->map(function (array $item) {
                $photo = $item['photo'] ?? null;
                $photoUrl = null;
                if ($photo) {
                    $photoUrl = (str_starts_with($photo, 'http') || str_starts_with($photo, '/'))
                        ? $photo
                        : asset('storage/' . $photo);
                }

                return [
                    'name' => (string) $item['name'],
                    'role' => (string) ($item['role'] ?? 'Kru Redaksi'),
                    'photo_url' => $photoUrl,
                ];
            })
            ->values()
            ->all();
    }
}
