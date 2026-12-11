<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('epaper_subscriptions')) {
            Schema::table('epaper_subscriptions', function (Blueprint $table) {
                if (! Schema::hasColumn('epaper_subscriptions', 'payment_screenshot')) {
                    $table->string('payment_screenshot', 255)->nullable()->after('payment_reference');
                }
            });
        }

        if (! Schema::hasTable('newsroom_notifications')) {
            Schema::create('newsroom_notifications', function (Blueprint $table) {
                $table->id();
                $table->string('audience', 20)->default('admin')->index();
                $table->string('recipient_email', 160)->nullable()->index();
                $table->string('category', 50)->default('system');
                $table->string('title', 200);
                $table->string('dzongkha_title', 200)->nullable();
                $table->text('message')->nullable();
                $table->string('action_url', 255)->nullable();
                $table->boolean('is_read')->default(false)->index();
                $table->timestamp('read_at')->nullable();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('newsroom_settings')) {
            $defaults = [
                'epaper_bank_account' => ['Bank of Bhutan • A/C: 100915334 • Gyalchi Sarshog', 'epaper'],
                'epaper_payment_qr' => ['public/uploads/images/gyalchi/default-payment-qr.svg', 'epaper'],
                'epaper_qr_caption_en' => ['Scan QR with BoB mBoB / BNB mPay / TBank / DK Bank, upload payment screenshot & enter Transaction ID below.', 'epaper'],
                'epaper_qr_caption_dz' => ['འབྲུག་དངུལ་ཁང་ mBoB / mPay QR འདི་སྐེན་འབད་དེ་ དངུལ་སྤྲོད་དཔར་དང་འབྱོར་ཨང་བཙུགས་གནང་།', 'epaper'],
            ];

            foreach ($defaults as $k => [$val, $grp]) {
                $exists = DB::table('newsroom_settings')->where('key', $k)->exists();
                if (! $exists) {
                    DB::table('newsroom_settings')->insert([
                        'key' => $k,
                        'value' => $val,
                        'group_name' => $grp,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('newsroom_notifications');
    }
};
