<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mpesa_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->nullable()->constrained('businesses')->nullOnDelete();
            $table->foreignId('payment_id')->nullable()->constrained('payments')->nullOnDelete();
            $table->string('trans_id')->unique();
            $table->string('checkout_request_id')->nullable()->index();
            $table->string('phone')->nullable()->index();
            $table->decimal('amount', 14, 2);
            $table->string('bill_reference')->nullable()->index();
            $table->string('first_name')->nullable();
            $table->string('business_short_code')->nullable()->index();
            $table->string('transaction_type')->nullable();
            $table->timestamp('transaction_date')->nullable();
            $table->enum('status', ['pending', 'completed', 'failed'])->default('pending')->index();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['business_id', 'created_at'], 'mpesa_business_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mpesa_transactions');
    }
};

