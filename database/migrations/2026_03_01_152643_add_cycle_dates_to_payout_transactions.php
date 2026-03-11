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
        Schema::table('payout_transactions', function (Blueprint $table) {
            $table->dateTime('cycle_start')->nullable()->after('paid_amount');
            $table->dateTime('cycle_end')->nullable()->after('cycle_start');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payout_transactions', function (Blueprint $table) {
            $table->dropColumn(['cycle_start','cycle_end']);
        });
    }
};
