<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('businesses', function (Blueprint $table) {
            $table->string('estate_type', 50)->nullable()->after('subdomain');
            $table->string('location')->nullable()->after('estate_type');
            $table->unsignedInteger('unit_count')->nullable()->after('location');
            $table->string('logo_path')->nullable()->after('unit_count');
            $table->timestamp('onboarding_completed_at')->nullable()->after('trial_ends_at');
        });
    }

    public function down(): void
    {
        Schema::table('businesses', function (Blueprint $table) {
            $table->dropColumn([
                'estate_type',
                'location',
                'unit_count',
                'logo_path',
                'onboarding_completed_at',
            ]);
        });
    }
};

