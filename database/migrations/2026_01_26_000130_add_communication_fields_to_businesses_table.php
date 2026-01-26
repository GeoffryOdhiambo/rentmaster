<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('businesses', function (Blueprint $table) {
            if (! Schema::hasColumn('businesses', 'enable_sms')) {
                $table->boolean('enable_sms')->default(false)->after('mpesa_consumer_secret');
            }
            if (! Schema::hasColumn('businesses', 'sms_provider')) {
                $table->string('sms_provider')->nullable()->after('enable_sms');
            }
            if (! Schema::hasColumn('businesses', 'sms_api_key')) {
                $table->string('sms_api_key')->nullable()->after('sms_provider');
            }
            if (! Schema::hasColumn('businesses', 'sms_username')) {
                $table->string('sms_username')->nullable()->after('sms_api_key');
            }
            if (! Schema::hasColumn('businesses', 'sms_sender_id')) {
                $table->string('sms_sender_id')->nullable()->after('sms_username');
            }
            if (! Schema::hasColumn('businesses', 'enable_whatsapp')) {
                $table->boolean('enable_whatsapp')->default(false)->after('sms_sender_id');
            }
            if (! Schema::hasColumn('businesses', 'whatsapp_provider')) {
                $table->string('whatsapp_provider')->nullable()->after('enable_whatsapp');
            }
            if (! Schema::hasColumn('businesses', 'whatsapp_token')) {
                $table->string('whatsapp_token', 1024)->nullable()->after('whatsapp_provider');
            }
            if (! Schema::hasColumn('businesses', 'whatsapp_phone_number')) {
                $table->string('whatsapp_phone_number')->nullable()->after('whatsapp_token');
            }
            if (! Schema::hasColumn('businesses', 'whatsapp_default_template')) {
                $table->string('whatsapp_default_template', 100)->nullable()->after('whatsapp_phone_number');
            }
            if (! Schema::hasColumn('businesses', 'whatsapp_default_language')) {
                $table->string('whatsapp_default_language', 20)->nullable()->after('whatsapp_default_template');
            }
            if (! Schema::hasColumn('businesses', 'message_channel')) {
                $table->string('message_channel')->nullable()->after('whatsapp_default_language');
            }
        });
    }

    public function down(): void
    {
        Schema::table('businesses', function (Blueprint $table) {
            $columns = [
                'enable_sms',
                'sms_provider',
                'sms_api_key',
                'sms_username',
                'sms_sender_id',
                'enable_whatsapp',
                'whatsapp_provider',
                'whatsapp_token',
                'whatsapp_phone_number',
                'whatsapp_default_template',
                'whatsapp_default_language',
                'message_channel',
            ];
            foreach ($columns as $column) {
                if (Schema::hasColumn('businesses', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
