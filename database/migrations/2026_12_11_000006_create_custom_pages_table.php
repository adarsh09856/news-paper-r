<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomPagesTable extends Migration
{
    public function up()
    {
        if (! Schema::hasTable('custom_pages')) {
            Schema::create('custom_pages', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('dzongkha_title')->nullable();
                $table->string('slug')->unique();
                $table->string('kicker')->nullable();
                $table->string('dzongkha_kicker')->nullable();
                $table->longText('content');
                $table->longText('dzongkha_content')->nullable();
                $table->string('image')->nullable();
                $table->boolean('show_in_menu')->default(false);
                $table->boolean('show_in_footer')->default(true);
                $table->boolean('status')->default(true);
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('custom_pages');
    }
}
