<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FooterSetting extends Model
{
    protected $fillable = [
        'brand_title',
        'brand_subtitle',
        'description',
        'source_label',
        'program_section_title',
        'show_programs',
        'nav_section_title',
        'nav_links',
        'studio_section_title',
        'studio_address',
        'redaksi_email',
        'redaksi_phone',
        'redaksi_whatsapp',
        'copyright_text',
        'tagline',
        'is_active',
    ];

    protected $casts = [
        'nav_links' => 'array',
        'show_programs' => 'boolean',
        'is_active' => 'boolean',
    ];

    public static function activeFooter(): ?self
    {
        return static::query()
            ->where('is_active', true)
            ->latest('id')
            ->first();
    }

    public static function defaultNavLinks(): array
    {
        return [
            ['label' => 'Live Streaming 24 Jam', 'url' => '/live', 'is_highlight' => false],
            ['label' => 'Jadwal Siaran WIT', 'url' => '/jadwal-siaran', 'is_highlight' => false],
            ['label' => 'Arsip Berita', 'url' => '/berita', 'is_highlight' => false],
            ['label' => 'Video Tayangan Ulang', 'url' => '/video', 'is_highlight' => false],
            ['label' => 'Tentang Kami', 'url' => '/tentang-kami', 'is_highlight' => false],
            ['label' => 'Kontak Redaksi', 'url' => '/kontak', 'is_highlight' => false],
            ['label' => 'Admin Control Room', 'url' => '/admin', 'is_highlight' => true],
        ];
    }
}
