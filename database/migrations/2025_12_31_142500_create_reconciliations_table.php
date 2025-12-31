<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reconciliations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->nullable()->constrained('businesses')->nullOnDelete();
            $table->foreignId('payment_id')->nullable()->constrained('payments')->nullOnDelete();

            $table->string('source', 50)->default('import')->index();
            $table->string('status', 20)->default('pending')->index(); // pending, matched, ignored, failed

            $table->date('occurred_on')->nullable()->index();
            $table->decimal('amount', 14, 2);
            $table->string('name')->nullable();
            $table->string('reference')->nullable()->index();
            $table->string('plot_number')->nullable()->index();

            $table->foreignId('matched_resident_id')->nullable()->constrained('residents')->nullOnDelete();
            $table->foreignId('matched_invoice_id')->nullable()->constrained('invoices')->nullOnDelete();
            $table->foreignId('matched_service_charge_id')->nullable()->constrained('service_charges')->nullOnDelete();

            $table->json('raw')->nullable();
            $table->timestamp('processed_at')->nullable()->index();
            $table->timestamps();

            $table->index(['business_id', 'status', 'created_at'], 'recon_business_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reconciliations');
    }
};

