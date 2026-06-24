<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_visits', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('business_id');
            $table->unsignedBigInteger('listing_id')->nullable();
            $table->unsignedBigInteger('buyer_id')->nullable();
            $table->string('visitor_name');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->dateTime('visit_date');
            $table->string('status')->default('scheduled'); // scheduled, completed, cancelled
            $table->text('feedback')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('business_id')->references('id')->on('businesses')->cascadeOnDelete();
            $table->foreign('listing_id')->references('id')->on('property_listings')->nullOnDelete();
            $table->foreign('buyer_id')->references('id')->on('buyers')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_visits');
    }
};
