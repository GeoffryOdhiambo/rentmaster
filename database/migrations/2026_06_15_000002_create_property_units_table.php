<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete();
            $table->string('unit_number', 100);
            $table->string('type')->nullable();
            $table->decimal('rent_amount', 12, 2)->default(0);
            $table->string('occupancy_status', 40)->default('vacant');
            $table->timestamps();

            $table->unique(['property_id', 'unit_number']);
            $table->index(['business_id', 'occupancy_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_units');
    }
};
