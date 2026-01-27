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
        Schema::table('service_charges', function (Blueprint $table) {
            $table->string('late_fee_type', 20)->nullable()->after('frequency');
            $table->decimal('late_fee_value', 12, 2)->default(0)->after('late_fee_type');
            $table->unsignedInteger('late_fee_grace_days')->default(0)->after('late_fee_value');
            $table->decimal('interest_rate', 6, 2)->default(0)->after('late_fee_grace_days');
            $table->unsignedInteger('interest_grace_days')->default(0)->after('interest_rate');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('service_charges', function (Blueprint $table) {
            $table->dropColumn([
                'late_fee_type',
                'late_fee_value',
                'late_fee_grace_days',
                'interest_rate',
                'interest_grace_days',
            ]);
        });
    }
};
