<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('footer_settings', function (Blueprint $table) {
            $table->id();
            $table->string('brand_title')->default('NUSA TV INDONESIA');
            $table->string('brand_subtitle')->default('Media Digital Detik Ambon');
            $table->text('description')->nullable();
            $table->string('source_label')->nullable();
            $table->string('program_section_title')->default('Program Unggulan');
            $table->boolean('show_programs')->default(true);
            $table->string('nav_section_title')->default('Navigasi');
            $table->json('nav_links')->nullable();
            $table->string('studio_section_title')->default('Studio & Redaksi Ambon');
            $table->text('studio_address')->nullable();
            $table->string('redaksi_email')->nullable();
            $table->string('redaksi_phone')->nullable();
            $table->string('redaksi_whatsapp')->nullable();
            $table->string('copyright_text')->nullable();
            $table->string('tagline')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('footer_settings');
    }
};
