<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('residents', function (Blueprint $table) {
            $table->foreignId('property_unit_id')
                ->nullable()
                ->after('resident_category_id')
                ->constrained('property_units')
                ->nullOnDelete();

            $table->unique('property_unit_id');
        });
    }

    public function down(): void
    {
        Schema::table('residents', function (Blueprint $table) {
            $table->dropUnique(['property_unit_id']);
            $table->dropConstrainedForeignId('property_unit_id');
        });
    }
};
