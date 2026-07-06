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
        Schema::table('businesses', function (Blueprint $table) {
            $table->boolean('tax_enabled')->default(false)->after('phone');
            $table->string('tax_name', 60)->default('VAT')->after('tax_enabled');     // e.g. VAT, GST, Levy
            $table->decimal('tax_rate', 5, 2)->default(0)->after('tax_name');          // e.g. 16.00 for 16%
            $table->string('tax_number', 100)->nullable()->after('tax_rate');          // KRA PIN / Tax reg number
            $table->string('currency', 10)->default('KES')->after('tax_number');
            $table->string('invoice_footer_text')->nullable()->after('currency');
        });
    }

    public function down(): void
    {
        Schema::table('businesses', function (Blueprint $table) {
            $table->dropColumn(['tax_enabled','tax_name','tax_rate','tax_number','currency','invoice_footer_text']);
        });
    }
};
