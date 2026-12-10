<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('advertisements')) {
            Schema::table('advertisements', function (Blueprint $table) {
                if (! Schema::hasColumn('advertisements', 'description')) {
                    $table->text('description')->nullable()->after('dzongkha_title');
                }
                if (! Schema::hasColumn('advertisements', 'dzongkha_description')) {
                    $table->text('dzongkha_description')->nullable()->after('description');
                }
                if (! Schema::hasColumn('advertisements', 'contact_info')) {
                    $table->string('contact_info', 255)->nullable()->after('target_url');
                }
            });
        }

        if (Schema::hasTable('epapers') && ! Schema::hasColumn('epapers', 'is_free')) {
            Schema::table('epapers', function (Blueprint $table) {
                $table->boolean('is_free')->default(false)->after('is_featured');
            });
        }

        if (! Schema::hasTable('epaper_subscriptions')) {
            Schema::create('epaper_subscriptions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('maanuser_id')->nullable();
                $table->string('subscriber_name', 160);
                $table->string('email', 160)->index();
                $table->string('phone', 60)->nullable();
                $table->string('plan_name', 120)->default('Annual Digital e-Paper');
                $table->unsignedInteger('amount_ngultrum')->default(500);
                $table->string('payment_method', 80)->nullable();
                $table->string('payment_reference', 160)->nullable();
                $table->string('status', 20)->default('pending')->index();
                $table->date('starts_at')->nullable();
                $table->date('expires_at')->nullable();
                $table->text('admin_notes')->nullable();
                $table->string('approved_by', 120)->nullable();
                $table->timestamps();
            });
        }

        // Seed official Gyalchi Sarshog masthead graphic & e-Paper paid subscription defaults
        if (Schema::hasTable('newsroom_settings')) {
            $defaults = [
                'masthead_use_image_banner' => ['1', 'features'],
                'masthead_banner_image' => ['public/uploads/images/gyalchi/gyalchi-header-banner.jpg', 'masthead'],
                'epaper_require_subscription' => ['1', 'epaper'],
                'epaper_plan_price' => ['Nu. 500 / Year', 'epaper'],
                'epaper_plan_name_en' => ['Annual Digital e-Paper Subscription', 'epaper'],
                'epaper_plan_name_dz' => ['ལོ་བསྟར་གློག་རིག་ཚགས་པར་མངགས་ཉོ།', 'epaper'],
                'epaper_payment_instructions_en' => ['Pay Nu. 500 via Bank of Bhutan A/C 100915334 (mBoB / Bank Transfer) and submit your transaction reference below for instant admin activation.', 'epaper'],
                'epaper_payment_instructions_dz' => ['འབྲུག་དངུལ་ཁང་རྩིས་ཨང་ 100915334 ཐོག་དངུལ་ཀྲམ་ ༥༠༠ བསྐྱལ་ཞིན་ན་ འོག་གི་འབྱོར་ཨང་བཙུགས་ཏེ་མངགས་ཉོ་འབད་གནང་།', 'epaper'],
                'enable_article_ads' => ['0', 'features'],
            ];

            foreach ($defaults as $k => [$val, $grp]) {
                DB::table('newsroom_settings')->updateOrInsert(
                    ['key' => $k],
                    ['value' => $val, 'group_name' => $grp, 'updated_at' => now()]
                );
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('epaper_subscriptions');
    }
};
