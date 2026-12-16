<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('playout_items', function (Blueprint $table) {
            if (! Schema::hasColumn('playout_items', 'video_file')) {
                $table->string('video_file')->nullable()->after('media_asset_id');
            }
            if (! Schema::hasColumn('playout_items', 'video_url')) {
                $table->string('video_url')->nullable()->after('video_file');
            }
        });
    }

    public function down(): void
    {
        Schema::table('playout_items', function (Blueprint $table) {
            $cols = [];
            if (Schema::hasColumn('playout_items', 'video_file')) {
                $cols[] = 'video_file';
            }
            if (Schema::hasColumn('playout_items', 'video_url')) {
                $cols[] = 'video_url';
            }
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });
    }
};
