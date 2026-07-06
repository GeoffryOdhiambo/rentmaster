<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('vendor_contractors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->string('name');
            $table->string('type', 60)->default('contractor'); // contractor | supplier | service_provider
            $table->string('contact_name', 150)->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('address')->nullable();
            $table->string('registration_number', 100)->nullable();
            $table->text('services')->nullable();       // what they do
            $table->text('contract_notes')->nullable(); // contract terms/notes
            $table->date('contract_start')->nullable();
            $table->date('contract_end')->nullable();
            $table->decimal('contract_value', 14, 2)->nullable();
            $table->string('status', 40)->default('active'); // active | inactive | blacklisted
            $table->integer('rating')->nullable();           // 1–5
            $table->text('performance_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendor_contractors');
    }
};
