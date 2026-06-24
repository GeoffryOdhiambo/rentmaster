<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales_agreements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('business_id');
            $table->unsignedBigInteger('listing_id');
            $table->unsignedBigInteger('buyer_id');
            $table->decimal('agreed_price', 14, 2);
            $table->decimal('commission_rate', 5, 2)->default(0);
            $table->decimal('commission_amount', 12, 2)->default(0);
            $table->date('agreement_date');
            $table->date('completion_date')->nullable();
            $table->string('status')->default('draft'); // draft, signed, completed, cancelled
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('business_id')->references('id')->on('businesses')->cascadeOnDelete();
            $table->foreign('listing_id')->references('id')->on('property_listings')->cascadeOnDelete();
            $table->foreign('buyer_id')->references('id')->on('buyers')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales_agreements');
    }
};
