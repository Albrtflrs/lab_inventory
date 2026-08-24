<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // For PostgreSQL - Drop and recreate the check constraint
        DB::statement('ALTER TABLE transactions DROP CONSTRAINT transactions_status_check;');
        DB::statement("
            ALTER TABLE transactions ADD CONSTRAINT transactions_status_check 
            CHECK (status IN ('pending', 'approved', 'returned', 'overdue', 'pending_return', 'rejected'))
        ");
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE transactions DROP CONSTRAINT transactions_status_check;');
        DB::statement("
            ALTER TABLE transactions ADD CONSTRAINT transactions_status_check 
            CHECK (status IN ('pending', 'approved', 'returned', 'overdue', 'rejected'))
        ");
    }
};