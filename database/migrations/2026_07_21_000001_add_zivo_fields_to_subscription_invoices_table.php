<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subscription_invoices', function (Blueprint $table) {
            $table->string('zivo_invoice_number')->nullable()->after('number')->index();
            $table->string('zivo_public_url')->nullable()->after('zivo_invoice_number');
            $table->string('zivo_external_id')->nullable()->after('zivo_public_url')->index();
        });
    }

    public function down(): void
    {
        Schema::table('subscription_invoices', function (Blueprint $table) {
            $table->dropColumn(['zivo_invoice_number', 'zivo_public_url', 'zivo_external_id']);
        });
    }
};
