<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAdminCrudControlsForCategoriesAndLandscapeAds extends Migration
{
    public function up()
    {
        if (Schema::hasTable('newscategories') && ! Schema::hasColumn('newscategories', 'sort_order')) {
            Schema::table('newscategories', function (Blueprint $table) {
                $table->integer('sort_order')->default(0)->after('menu_publish');
            });
        }

        if (Schema::hasTable('advertisements')) {
            Schema::table('advertisements', function (Blueprint $table) {
                if (! Schema::hasColumn('advertisements', 'ad_type')) {
                    $table->string('ad_type', 40)->default('slot')->after('id');
                }
                if (! Schema::hasColumn('advertisements', 'title')) {
                    $table->string('title')->nullable()->after('ad_type');
                }
                if (! Schema::hasColumn('advertisements', 'dzongkha_title')) {
                    $table->string('dzongkha_title')->nullable()->after('title');
                }
                if (! Schema::hasColumn('advertisements', 'landscape_image')) {
                    $table->string('landscape_image')->nullable()->after('dzongkha_title');
                }
                if (! Schema::hasColumn('advertisements', 'target_url')) {
                    $table->string('target_url')->nullable()->after('landscape_image');
                }
                if (! Schema::hasColumn('advertisements', 'sort_order')) {
                    $table->integer('sort_order')->default(0)->after('target_url');
                }
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('newscategories') && Schema::hasColumn('newscategories', 'sort_order')) {
            Schema::table('newscategories', function (Blueprint $table) {
                $table->dropColumn('sort_order');
            });
        }

        if (Schema::hasTable('advertisements')) {
            Schema::table('advertisements', function (Blueprint $table) {
                $cols = array_values(array_filter([
                    Schema::hasColumn('advertisements', 'ad_type') ? 'ad_type' : null,
                    Schema::hasColumn('advertisements', 'title') ? 'title' : null,
                    Schema::hasColumn('advertisements', 'dzongkha_title') ? 'dzongkha_title' : null,
                    Schema::hasColumn('advertisements', 'landscape_image') ? 'landscape_image' : null,
                    Schema::hasColumn('advertisements', 'target_url') ? 'target_url' : null,
                    Schema::hasColumn('advertisements', 'sort_order') ? 'sort_order' : null,
                ]));
                if (! empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
}
