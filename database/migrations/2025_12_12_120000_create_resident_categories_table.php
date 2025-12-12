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
        Schema::create('resident_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->string('name');
            $table->string('color', 20)->nullable();
            $table->string('description')->nullable();
            $table->timestamps();

            $table->unique(['business_id', 'name']);
        });

        Schema::table('residents', function (Blueprint $table) {
            $table->foreignId('resident_category_id')
                ->nullable()
                ->after('business_id')
                ->constrained('resident_categories')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('residents', function (Blueprint $table) {
            $table->dropConstrainedForeignId('resident_category_id');
        });

        Schema::dropIfExists('resident_categories');
    }
};
