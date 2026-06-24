<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitors', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('business_id');
            $table->unsignedBigInteger('property_id')->nullable();
            $table->string('visitor_name');
            $table->string('phone')->nullable();
            $table->string('id_number')->nullable();
            $table->string('vehicle_registration')->nullable();
            $table->unsignedBigInteger('host_resident_id')->nullable();
            $table->string('host_name')->nullable();
            $table->string('purpose')->nullable();
            $table->string('visitor_type')->default('visitor'); // visitor, delivery
            $table->timestamp('check_in_at')->nullable();
            $table->timestamp('check_out_at')->nullable();
            $table->string('badge_number')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('business_id')->references('id')->on('businesses')->cascadeOnDelete();
            $table->foreign('property_id')->references('id')->on('properties')->nullOnDelete();
            $table->foreign('host_resident_id')->references('id')->on('residents')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitors');
    }
};
