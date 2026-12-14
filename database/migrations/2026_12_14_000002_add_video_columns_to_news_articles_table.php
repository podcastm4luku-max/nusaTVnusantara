<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news_articles', function (Blueprint $table) {
            if (! Schema::hasColumn('news_articles', 'video_file')) {
                $table->string('video_file')->nullable()->after('image_caption');
            }
            if (! Schema::hasColumn('news_articles', 'video_caption')) {
                $table->string('video_caption')->nullable()->after('video_file');
            }
        });
    }

    public function down(): void
    {
        Schema::table('news_articles', function (Blueprint $table) {
            $table->dropColumn(['video_file', 'video_caption']);
        });
    }
};
