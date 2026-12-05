<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDzongkhaSummaryToNews extends Migration
{
    public function up()
    {
        if (Schema::hasTable('news') && ! Schema::hasColumn('news', 'dzongkha_summary')) {
            Schema::table('news', function (Blueprint $table) {
                $table->text('dzongkha_summary')->nullable()->after('dzongkha_title');
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('news') && Schema::hasColumn('news', 'dzongkha_summary')) {
            Schema::table('news', function (Blueprint $table) {
                $table->dropColumn('dzongkha_summary');
            });
        }
    }
}
