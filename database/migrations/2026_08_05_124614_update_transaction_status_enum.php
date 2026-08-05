<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'pgsql') {
            DB::statement("ALTER TABLE transactions ALTER COLUMN status TYPE VARCHAR(255)");
            DB::statement("DROP TYPE IF EXISTS transaction_status_enum");
            DB::statement("CREATE TYPE transaction_status_enum AS ENUM ('pending', 'approved', 'rejected', 'returned')");
            DB::statement("ALTER TABLE transactions ALTER COLUMN status TYPE transaction_status_enum USING status::transaction_status_enum");
            DB::statement("ALTER TABLE transactions ALTER COLUMN status SET DEFAULT 'pending'");
        } elseif ($driver === 'mysql') {
            DB::statement("ALTER TABLE transactions MODIFY status ENUM('pending', 'approved', 'rejected', 'returned') DEFAULT 'pending'");
        }
        // For SQLite, we do nothing (status is already a string)
    }

    public function down()
    {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'pgsql') {
            DB::statement("ALTER TABLE transactions ALTER COLUMN status TYPE VARCHAR(255)");
            DB::statement("DROP TYPE IF EXISTS transaction_status_enum");
        } elseif ($driver === 'mysql') {
            DB::statement("ALTER TABLE transactions MODIFY status VARCHAR(255) DEFAULT 'pending'");
        }
    }
};