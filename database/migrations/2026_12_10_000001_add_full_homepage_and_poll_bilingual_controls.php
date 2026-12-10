<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('poll_options') && ! Schema::hasColumn('poll_options', 'dzongkha_label')) {
            Schema::table('poll_options', function (Blueprint $table) {
                $table->string('dzongkha_label')->nullable()->after('label');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('poll_options') && Schema::hasColumn('poll_options', 'dzongkha_label')) {
            Schema::table('poll_options', function (Blueprint $table) {
                $table->dropColumn('dzongkha_label');
            });
        }
    }
};
