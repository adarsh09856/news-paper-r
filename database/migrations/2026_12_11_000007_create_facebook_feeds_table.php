<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFacebookFeedsTable extends Migration
{
    public function up()
    {
        if (! Schema::hasTable('facebook_feeds')) {
            Schema::create('facebook_feeds', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('dzongkha_title')->nullable();
                $table->string('post_url', 500)->nullable();
                $table->string('image', 500)->nullable();
                $table->date('post_date')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('facebook_feeds');
    }
}
