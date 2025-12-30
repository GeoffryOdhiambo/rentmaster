<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->foreignId('service_charge_id')
                ->nullable()
                ->after('resident_id')
                ->constrained('service_charges')
                ->nullOnDelete();
        });

        $chargeByInvoice = DB::table('invoice_items')
            ->select('invoice_id', DB::raw('MIN(service_charge_id) as service_charge_id'))
            ->whereNotNull('service_charge_id')
            ->groupBy('invoice_id')
            ->havingRaw('COUNT(DISTINCT service_charge_id) = 1')
            ->get();

        foreach ($chargeByInvoice as $row) {
            DB::table('invoices')
                ->where('id', $row->invoice_id)
                ->whereNull('service_charge_id')
                ->update(['service_charge_id' => $row->service_charge_id]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropConstrainedForeignId('service_charge_id');
        });
    }
};

