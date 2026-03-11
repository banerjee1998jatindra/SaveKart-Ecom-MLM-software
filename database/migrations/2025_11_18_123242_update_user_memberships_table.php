<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;


return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('user_memberships', function (Blueprint $table) {
            DB::statement("ALTER TABLE user_memberships MODIFY plan_status ENUM('active','inactive','cancelled','completed') DEFAULT 'inactive'");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_memberships', function (Blueprint $table) {
            DB::statement("ALTER TABLE user_memberships MODIFY plan_status ENUM('active','inactive','cancelled') DEFAULT 'inactive'");
        });
    }
};
