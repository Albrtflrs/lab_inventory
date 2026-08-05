<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Modify the ENUM column to include all roles
        DB::statement("ALTER TABLE users MODIFY role ENUM('student', 'teacher', 'admin', 'super_admin') DEFAULT 'student'");
    }

    public function down(): void
    {
        // Rollback to original ENUM (if needed)
        DB::statement("ALTER TABLE users MODIFY role ENUM('student', 'teacher') DEFAULT 'student'");
    }
};