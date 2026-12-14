<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('redaksi_contacts', function (Blueprint $table) {
            if (! Schema::hasColumn('redaksi_contacts', 'crew_members')) {
                $table->json('crew_members')->nullable()->after('broadcast_hours');
            }
        });
    }

    public function down(): void
    {
        Schema::table('redaksi_contacts', function (Blueprint $table) {
            $table->dropColumn('crew_members');
        });
    }
};
