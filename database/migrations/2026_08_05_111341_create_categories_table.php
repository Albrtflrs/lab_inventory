<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table) {
                $table->id();
                $table->string('name')->unique();
                $table->timestamps();
            });
        } else {
            // If table exists but the 'name' column is missing, add it
            if (!Schema::hasColumn('categories', 'name')) {
                Schema::table('categories', function (Blueprint $table) {
                    $table->string('name')->unique();
                });
            }
            if (!Schema::hasColumn('categories', 'created_at')) {
                Schema::table('categories', function (Blueprint $table) {
                    $table->timestamps();
                });
            }
        }
    }

    public function down()
    {
        Schema::dropIfExists('categories');
    }
};