<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDzongkhaBodyAndTranslationReviewColumns extends Migration
{
    public function up()
    {
        if (Schema::hasTable('news')) {
            Schema::table('news', function (Blueprint $table) {
                if (! Schema::hasColumn('news', 'dzongkha_description')) {
                    $table->longText('dzongkha_description')->nullable()->after('dzongkha_summary');
                }
                if (! Schema::hasColumn('news', 'translation_reviewed')) {
                    $table->boolean('translation_reviewed')->default(false)->after('status');
                }
            });
        }

        if (Schema::hasTable('blogs')) {
            Schema::table('blogs', function (Blueprint $table) {
                if (! Schema::hasColumn('blogs', 'dzongkha_title')) {
                    $table->string('dzongkha_title')->nullable()->after('title');
                }
                if (! Schema::hasColumn('blogs', 'dzongkha_summary')) {
                    $table->text('dzongkha_summary')->nullable()->after('dzongkha_title');
                }
                if (! Schema::hasColumn('blogs', 'dzongkha_description')) {
                    $table->longText('dzongkha_description')->nullable()->after('dzongkha_summary');
                }
                if (! Schema::hasColumn('blogs', 'translation_reviewed')) {
                    $table->boolean('translation_reviewed')->default(false)->after('status');
                }
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('news')) {
            Schema::table('news', function (Blueprint $table) {
                $cols = array_values(array_filter([
                    Schema::hasColumn('news', 'dzongkha_description') ? 'dzongkha_description' : null,
                    Schema::hasColumn('news', 'translation_reviewed') ? 'translation_reviewed' : null,
                ]));
                if (! empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }

        if (Schema::hasTable('blogs')) {
            Schema::table('blogs', function (Blueprint $table) {
                $cols = array_values(array_filter([
                    Schema::hasColumn('blogs', 'dzongkha_title') ? 'dzongkha_title' : null,
                    Schema::hasColumn('blogs', 'dzongkha_summary') ? 'dzongkha_summary' : null,
                    Schema::hasColumn('blogs', 'dzongkha_description') ? 'dzongkha_description' : null,
                    Schema::hasColumn('blogs', 'translation_reviewed') ? 'translation_reviewed' : null,
                ]));
                if (! empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
}
