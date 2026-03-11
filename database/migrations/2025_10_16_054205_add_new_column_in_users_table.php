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
        Schema::table('users', function (Blueprint $table) {
             $table->enum('membership_status', ['active', 'inactive', 'pending'])
                  ->default('inactive')
                  ->after('aadhar_card_number');
            $table->decimal('wallet', 10, 2)->default(0.00)->after('membership_status');
            $table->string('sponsor_id')->nullable()->after('wallet');
            $table->unsignedBigInteger('parent_id')->nullable()->after('sponsor_id');

            $table->foreign('parent_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['membership_status', 'wallet']);
        });
    }
};
