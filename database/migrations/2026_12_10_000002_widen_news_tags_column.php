<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();
        if (in_array($driver, ['mysql', 'mariadb'], true) && Schema::hasColumn('news', 'tags')) {
            DB::statement('ALTER TABLE `news` MODIFY COLUMN `tags` VARCHAR(255) NULL');
        } else {
            Schema::table('news', function (Blueprint $table) {
                $table->string('tags', 255)->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        // Keep widened tags column non-destructive on rollback.
    }
};
