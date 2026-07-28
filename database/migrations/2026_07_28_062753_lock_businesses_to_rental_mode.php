<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('businesses', function (Blueprint $table) {
            $table->dropColumn('management_mode');
        });

        Schema::table('businesses', function (Blueprint $table) {
            $table->string('management_mode')->default('rental')->after('estate_type');
        });

        DB::table('businesses')->update(['management_mode' => 'rental']);
    }

    public function down(): void
    {
        Schema::table('businesses', function (Blueprint $table) {
            $table->dropColumn('management_mode');
        });

        Schema::table('businesses', function (Blueprint $table) {
            $table->string('management_mode')->default('hybrid')->after('estate_type');
        });
    }
};
