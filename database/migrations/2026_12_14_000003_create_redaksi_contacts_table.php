<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('redaksi_contacts', function (Blueprint $table) {
            $table->id();
            $table->string('section_badge')->default('Layanan Pemirsa & Redaksi');
            $table->string('page_title')->default('Kontak Redaksi NUSA TV Indonesia');
            $table->text('page_description')->nullable();
            $table->string('studio_title')->default('Studio & Kantor Redaksi');
            $table->text('studio_address');
            $table->string('redaksi_email');
            $table->string('redaksi_phone')->nullable();
            $table->string('redaksi_whatsapp')->nullable();
            $table->string('broadcast_hours')->default('24 Jam Nonstop • Waktu Indonesia Timur (WIT)');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('redaksi_contacts');
    }
};
