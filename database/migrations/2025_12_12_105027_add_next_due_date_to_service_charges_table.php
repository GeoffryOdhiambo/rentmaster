<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('service_charges', function (Blueprint $table) {
            $table->date('next_due_date')->nullable()->after('amount');
        });

        $frequencyMap = [
            'one_time' => 'one_time',
            'one-time' => 'one_time',
            'One-time' => 'one_time',
            'One time' => 'one_time',
            'weekly' => 'weekly',
            'Weekly' => 'weekly',
            'biweekly' => 'biweekly',
            'Biweekly' => 'biweekly',
            'monthly' => 'monthly',
            'Monthly' => 'monthly',
            'quarterly' => 'quarterly',
            'Quarterly' => 'quarterly',
            'biannually' => 'biannually',
            'Bi-annually' => 'biannually',
            'Biannually' => 'biannually',
            'annually' => 'annually',
            'Annually' => 'annually',
            'custom_schedule' => 'custom_schedule',
            'Custom schedule' => 'custom_schedule',
        ];

        DB::table('service_charges')
            ->orderBy('id')
            ->lazyById()
            ->each(function ($charge) use ($frequencyMap): void {
                $slug = $frequencyMap[$charge->frequency] ?? $charge->frequency;

                DB::table('service_charges')
                    ->where('id', $charge->id)
                    ->update([
                        'next_due_date' => $charge->next_due_date ?? Carbon::now()->toDateString(),
                        'frequency' => $slug,
                    ]);
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('service_charges', function (Blueprint $table) {
            $table->dropColumn('next_due_date');
        });
    }
};
