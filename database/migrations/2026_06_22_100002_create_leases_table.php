<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leases', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('business_id');
            $table->unsignedBigInteger('resident_id');
            $table->unsignedBigInteger('unit_id')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('rent_amount', 12, 2);
            $table->decimal('deposit_amount', 12, 2)->default(0);
            $table->boolean('deposit_paid')->default(false);
            $table->string('status')->default('active'); // active, expired, terminated, renewed
            $table->integer('renewal_notice_days')->default(30);
            $table->text('terms')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('business_id')->references('id')->on('businesses')->cascadeOnDelete();
            $table->foreign('resident_id')->references('id')->on('residents')->cascadeOnDelete();
            $table->foreign('unit_id')->references('id')->on('property_units')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leases');
    }
};
