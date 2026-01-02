<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('invoices')) {
            return;
        }

        DB::statement(
            "UPDATE invoices SET status = CASE WHEN balance <= 0 THEN 'closed' ELSE 'pending' END"
        );
    }

    public function down(): void
    {
        // Irreversible: legacy statuses are intentionally collapsed into pending/closed.
    }
};

