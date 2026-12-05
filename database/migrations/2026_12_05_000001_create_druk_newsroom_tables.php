<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDrukNewsroomTables extends Migration
{
    public function up()
    {
        if (Schema::hasTable('news') && ! Schema::hasColumn('news', 'dzongkha_title')) {
            Schema::table('news', function (Blueprint $table) {
                $table->string('dzongkha_title')->nullable()->after('title');
                $table->string('location')->nullable()->default('Thimphu')->after('date');
            });
        }

        if (Schema::hasTable('newscategories') && ! Schema::hasColumn('newscategories', 'dzongkha_name')) {
            Schema::table('newscategories', function (Blueprint $table) {
                $table->string('dzongkha_name')->nullable()->after('name');
            });
        }

        if (Schema::hasTable('users') && ! Schema::hasColumn('users', 'bureau_location')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('bureau_location')->nullable()->default('Thimphu')->after('appointed_date');
                $table->string('beat_title')->nullable()->after('bureau_location');
            });
        }

        if (! Schema::hasTable('bhutan_events')) {
            Schema::create('bhutan_events', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('dzongkha_title')->nullable();
                $table->string('day_label', 10)->default('04');
                $table->string('month_label', 15)->default('DEC');
                $table->string('year_label', 10)->default('2026');
                $table->string('location')->default('Thimphu');
                $table->text('description')->nullable();
                $table->string('category')->default('Festival');
                $table->boolean('is_featured')->default(true);
                $table->boolean('status')->default(true);
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('epapers')) {
            Schema::create('epapers', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('dzongkha_title')->nullable();
                $table->date('edition_date');
                $table->string('edition_label')->nullable();
                $table->integer('pages_count')->default(12);
                $table->string('language_label')->default('Dzongkha & English');
                $table->string('pdf_path')->nullable();
                $table->string('cover_image')->nullable();
                $table->text('summary')->nullable();
                $table->boolean('is_featured')->default(false);
                $table->boolean('status')->default(true);
                $table->unsignedInteger('downloads_count')->default(0);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('polls')) {
            Schema::create('polls', function (Blueprint $table) {
                $table->id();
                $table->string('kicker')->default('READER POLL');
                $table->string('question');
                $table->string('dzongkha_question')->nullable();
                $table->boolean('is_active')->default(true);
                $table->dateTime('closes_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('poll_options')) {
            Schema::create('poll_options', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('poll_id');
                $table->string('label');
                $table->unsignedInteger('votes_count')->default(0);
                $table->integer('sort_order')->default(0);
                $table->timestamps();
                $table->foreign('poll_id')->references('id')->on('polls')->onDelete('cascade');
            });
        }

        if (! Schema::hasTable('poll_votes')) {
            Schema::create('poll_votes', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('poll_id');
                $table->unsignedBigInteger('poll_option_id');
                $table->string('voter_hash', 80);
                $table->timestamps();
                $table->foreign('poll_id')->references('id')->on('polls')->onDelete('cascade');
                $table->foreign('poll_option_id')->references('id')->on('poll_options')->onDelete('cascade');
                $table->unique(['poll_id', 'voter_hash']);
            });
        }

        if (! Schema::hasTable('news_tips')) {
            Schema::create('news_tips', function (Blueprint $table) {
                $table->id();
                $table->string('sender_name')->nullable();
                $table->string('location')->nullable()->default('Thimphu');
                $table->string('contact_info')->nullable();
                $table->text('tip_content');
                $table->string('status', 30)->default('new');
                $table->unsignedBigInteger('assigned_reporter_id')->nullable();
                $table->text('admin_notes')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('newsroom_settings')) {
            Schema::create('newsroom_settings', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->longText('value')->nullable();
                $table->string('group_name', 50)->default('general');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('newsroom_audit_logs')) {
            Schema::create('newsroom_audit_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('user_name')->nullable();
                $table->string('role_name')->nullable();
                $table->string('action');
                $table->string('target_type')->nullable();
                $table->string('target_id')->nullable();
                $table->text('details')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('newsroom_audit_logs');
        Schema::dropIfExists('newsroom_settings');
        Schema::dropIfExists('news_tips');
        Schema::dropIfExists('poll_votes');
        Schema::dropIfExists('poll_options');
        Schema::dropIfExists('polls');
        Schema::dropIfExists('epapers');
        Schema::dropIfExists('bhutan_events');
    }
}
