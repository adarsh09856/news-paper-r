<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewsroomCrudEnhancements extends Migration
{
    public function up()
    {
        if (Schema::hasTable('newscomments')) {
            Schema::table('newscomments', function (Blueprint $table) {
                if (! Schema::hasColumn('newscomments', 'status')) {
                    $table->tinyInteger('status')->default(1)->after('comment');
                }
                if (! Schema::hasColumn('newscomments', 'editor_reply')) {
                    $table->text('editor_reply')->nullable()->after('status');
                }
                if (! Schema::hasColumn('newscomments', 'replied_by')) {
                    $table->string('replied_by')->nullable()->after('editor_reply');
                }
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('newscomments')) {
            Schema::table('newscomments', function (Blueprint $table) {
                if (Schema::hasColumn('newscomments', 'status')) {
                    $table->dropColumn('status');
                }
                if (Schema::hasColumn('newscomments', 'editor_reply')) {
                    $table->dropColumn('editor_reply');
                }
                if (Schema::hasColumn('newscomments', 'replied_by')) {
                    $table->dropColumn('replied_by');
                }
            });
        }
    }
}
