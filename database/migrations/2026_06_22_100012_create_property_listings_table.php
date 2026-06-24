<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_listings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('business_id');
            $table->unsignedBigInteger('property_id')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('listing_type'); // sale, rent
            $table->decimal('price', 14, 2);
            $table->string('status')->default('available'); // available, reserved, sold, rented
            $table->integer('bedrooms')->nullable();
            $table->integer('bathrooms')->nullable();
            $table->decimal('size_sqm', 10, 2)->nullable();
            $table->string('location')->nullable();
            $table->string('address')->nullable();
            $table->text('features')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamps();

            $table->foreign('business_id')->references('id')->on('businesses')->cascadeOnDelete();
            $table->foreign('property_id')->references('id')->on('properties')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_listings');
    }
};
