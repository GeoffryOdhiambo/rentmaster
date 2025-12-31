<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('businesses', function (Blueprint $table) {
            $table->string('mpesa_base_url')->nullable()->after('trial_ends_at');
            $table->string('mpesa_paybill_number')->nullable()->after('mpesa_base_url');
            $table->string('mpesa_short_code')->nullable()->after('mpesa_paybill_number');
            $table->string('mpesa_passkey')->nullable()->after('mpesa_short_code');
            $table->string('mpesa_consumer_key')->nullable()->after('mpesa_passkey');
            $table->string('mpesa_consumer_secret')->nullable()->after('mpesa_consumer_key');
            $table->string('mpesa_stk_callback_url')->nullable()->after('mpesa_consumer_secret');

            $table->foreignId('mpesa_default_service_charge_id')
                ->nullable()
                ->after('mpesa_stk_callback_url')
                ->constrained('service_charges')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('businesses', function (Blueprint $table) {
            $table->dropConstrainedForeignId('mpesa_default_service_charge_id');
            $table->dropColumn([
                'mpesa_base_url',
                'mpesa_paybill_number',
                'mpesa_short_code',
                'mpesa_passkey',
                'mpesa_consumer_key',
                'mpesa_consumer_secret',
                'mpesa_stk_callback_url',
            ]);
        });
    }
};

