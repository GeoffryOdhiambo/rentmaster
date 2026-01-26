<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('businesses', function (Blueprint $table) {
            if (! Schema::hasColumn('businesses', 'payment_account_format')) {
                $table->string('payment_account_format')->nullable()->after('mpesa_paybill_number');
            }
            if (! Schema::hasColumn('businesses', 'payment_account_number')) {
                $table->string('payment_account_number')->nullable()->after('payment_account_format');
            }
        });
    }

    public function down(): void
    {
        Schema::table('businesses', function (Blueprint $table) {
            $columns = ['payment_account_format', 'payment_account_number'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('businesses', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
