<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('redaksi')->after('email');
            }
            if (! Schema::hasColumn('users', 'title')) {
                $table->string('title')->nullable()->after('role');
            }
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('color')->default('#dc2626');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('role'); // Presenter, Reporter, Produser, Narasumber
            $table->string('department')->nullable();
            $table->string('photo')->nullable();
            $table->text('bio')->nullable();
            $table->json('social_links')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('tv_programs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('tagline')->nullable();
            $table->text('description')->nullable();
            $table->string('thumbnail')->nullable();
            $table->string('schedule_label')->nullable(); // e.g., "06.00 • 12.00 • 18.00 WIT"
            $table->string('category')->default('Berita');
            $table->foreignId('host_id')->nullable()->constrained('team_members')->nullOnDelete();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('broadcast_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tv_program_id')->nullable()->constrained('tv_programs')->nullOnDelete();
            $table->string('program_name');
            $table->string('day_of_week')->default('daily'); // daily, monday..sunday
            $table->time('start_time');
            $table->time('end_time');
            $table->boolean('is_special')->default(false);
            $table->string('episode_title')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['day_of_week', 'start_time']);
        });

        Schema::create('news_articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->foreignId('tv_program_id')->nullable()->constrained('tv_programs')->nullOnDelete();
            $table->foreignId('author_id')->nullable()->constrained('team_members')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->longText('content');
            $table->string('featured_image')->nullable();
            $table->string('image_caption')->nullable();
            $table->boolean('is_headline')->default(false);
            $table->boolean('is_breaking')->default(false);
            $table->string('status')->default('published'); // draft, published
            $table->unsignedBigInteger('views')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'published_at']);
        });

        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tv_program_id')->nullable()->constrained('tv_programs')->nullOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('thumbnail')->nullable();
            $table->string('video_url')->nullable();
            $table->string('video_file')->nullable();
            $table->string('duration_label')->default('15:00');
            $table->boolean('is_featured')->default(false);
            $table->string('status')->default('published');
            $table->unsignedBigInteger('views')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('breaking_news', function (Blueprint $table) {
            $table->id();
            $table->string('label')->default('BREAKING NEWS');
            $table->string('content');
            $table->string('link_url')->nullable();
            $table->unsignedInteger('priority')->default(10);
            $table->boolean('is_active')->default(true);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        Schema::create('media_assets', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('asset_type')->default('program'); // program, news, dialog, documentary, commercial, bumper, filler
            $table->string('file_path')->nullable();
            $table->string('vps_path')->nullable(); // e.g., /opt/detik-ambon-playout/media/detik-news-pagi.mp4
            $table->unsignedInteger('duration_seconds')->default(3600);
            $table->string('resolution')->default('1920x1080');
            $table->unsignedInteger('bitrate_kbps')->default(4000);
            $table->foreignId('tv_program_id')->nullable()->constrained('tv_programs')->nullOnDelete();
            $table->string('status')->default('ready'); // ready, processing, archived
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('playout_playlists', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('broadcast_date');
            $table->string('mode')->default('auto'); // auto, manual
            $table->boolean('is_loop')->default(true);
            $table->boolean('is_active')->default(true);
            $table->string('status')->default('playing'); // scheduled, playing, paused, completed
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('playout_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('playout_playlist_id')->constrained('playout_playlists')->cascadeOnDelete();
            $table->foreignId('media_asset_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $table->foreignId('tv_program_id')->nullable()->constrained('tv_programs')->nullOnDelete();
            $table->string('title');
            $table->string('item_type')->default('program'); // program, commercial, bumper, breaking, live
            $table->time('scheduled_start');
            $table->time('scheduled_end')->nullable();
            $table->unsignedInteger('duration_seconds')->default(3600);
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('status')->default('waiting'); // waiting, next, playing, completed, skipped
            $table->timestamp('actual_started_at')->nullable();
            $table->timestamp('actual_ended_at')->nullable();
            $table->timestamps();

            $table->index(['playout_playlist_id', 'sort_order']);
        });

        Schema::create('broadcast_logs', function (Blueprint $table) {
            $table->id();
            $table->string('event_type')->default('program_change');
            $table->string('program_name')->nullable();
            $table->string('mode')->default('AUTO');
            $table->string('status')->default('OK');
            $table->string('operator_name')->default('AUTO PLAYOUT ENGINE');
            $table->text('message');
            $table->timestamp('logged_at')->useCurrent();
            $table->timestamps();
        });

        Schema::create('broadcast_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('group')->default('general');
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('subject');
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });

        Schema::create('page_visits', function (Blueprint $table) {
            $table->id();
            $table->date('visit_date');
            $table->string('path');
            $table->string('page_title')->nullable();
            $table->unsignedBigInteger('views_count')->default(1);
            $table->timestamps();

            $table->unique(['visit_date', 'path']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_visits');
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('broadcast_settings');
        Schema::dropIfExists('broadcast_logs');
        Schema::dropIfExists('playout_items');
        Schema::dropIfExists('playout_playlists');
        Schema::dropIfExists('media_assets');
        Schema::dropIfExists('breaking_news');
        Schema::dropIfExists('videos');
        Schema::dropIfExists('news_articles');
        Schema::dropIfExists('broadcast_schedules');
        Schema::dropIfExists('tv_programs');
        Schema::dropIfExists('team_members');
        Schema::dropIfExists('categories');
    }
};
