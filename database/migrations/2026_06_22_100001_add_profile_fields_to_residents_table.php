<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('residents', function (Blueprint $table) {
            $table->date('date_of_birth')->nullable()->after('id_number');
            $table->string('nationality')->nullable()->after('date_of_birth');
            $table->string('occupation')->nullable()->after('nationality');
            $table->string('tenant_type')->default('individual')->after('occupation'); // individual, company
            $table->string('company_name')->nullable()->after('tenant_type');
            $table->string('emergency_contact_name')->nullable()->after('company_name');
            $table->string('emergency_contact_phone')->nullable()->after('emergency_contact_name');
            $table->string('emergency_contact_relationship')->nullable()->after('emergency_contact_phone');
            $table->date('move_in_date')->nullable()->after('emergency_contact_relationship');
            $table->date('move_out_date')->nullable()->after('move_in_date');
            $table->string('portal_password')->nullable()->after('move_out_date');
            $table->string('portal_token')->nullable()->after('portal_password');
        });
    }

    public function down(): void
    {
        Schema::table('residents', function (Blueprint $table) {
            $table->dropColumn([
                'date_of_birth','nationality','occupation','tenant_type','company_name',
                'emergency_contact_name','emergency_contact_phone','emergency_contact_relationship',
                'move_in_date','move_out_date','portal_password','portal_token',
            ]);
        });
    }
};
