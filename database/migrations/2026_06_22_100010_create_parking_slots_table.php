<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parking_slots', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('business_id');
            $table->unsignedBigInteger('property_id')->nullable();
            $table->string('slot_number');
            $table->string('type')->default('open'); // covered, open, disabled
            $table->string('status')->default('available'); // available, occupied, reserved
            $table->decimal('monthly_fee', 10, 2)->default(0);
            $table->unsignedBigInteger('assigned_to_resident_id')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('business_id')->references('id')->on('businesses')->cascadeOnDelete();
            $table->foreign('property_id')->references('id')->on('properties')->nullOnDelete();
            $table->foreign('assigned_to_resident_id')->references('id')->on('residents')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parking_slots');
    }
};
