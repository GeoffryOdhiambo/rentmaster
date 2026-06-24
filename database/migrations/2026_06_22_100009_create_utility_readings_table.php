<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('utility_readings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('business_id');
            $table->unsignedBigInteger('unit_id');
            $table->string('utility_type'); // water, electricity, gas
            $table->decimal('previous_reading', 12, 3)->default(0);
            $table->decimal('current_reading', 12, 3);
            $table->date('reading_date');
            $table->decimal('units_consumed', 12, 3)->virtualAs('current_reading - previous_reading');
            $table->decimal('rate_per_unit', 10, 4)->default(0);
            $table->decimal('amount', 12, 2)->default(0);
            $table->boolean('billed')->default(false);
            $table->unsignedBigInteger('invoice_id')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('business_id')->references('id')->on('businesses')->cascadeOnDelete();
            $table->foreign('unit_id')->references('id')->on('property_units')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('utility_readings');
    }
};
