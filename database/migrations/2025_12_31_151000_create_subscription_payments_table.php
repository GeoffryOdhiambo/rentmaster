<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('subscription_invoice_id')->nullable()->constrained('subscription_invoices')->nullOnDelete();
            $table->decimal('amount', 14, 2)->default(0);
            $table->date('paid_on')->nullable();
            $table->string('reference')->nullable()->index();
            $table->string('method')->nullable();
            $table->text('notes')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['business_id', 'created_at'], 'subscription_payments_business_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_payments');
    }
};

