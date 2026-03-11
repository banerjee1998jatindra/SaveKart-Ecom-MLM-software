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
            $table->string('bank_account_number')->nullable()->after('aadhar_card_number');
            $table->string('bank_ifsc_code')->nullable()->after('bank_account_number');
            $table->string('bank_name')->nullable()->after('bank_ifsc_code');
            $table->string('bank_acc_holder_name')->nullable()->after('bank_name');
            $table->enum('kyc_status', ['pending', 'success'])->default('pending')->after('bank_acc_holder_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'bank_account_number',
                'bank_ifsc_code',
                'bank_name',
                'bank_acc_holder_name',
                'kyc_status'
            ]);
        });
    }
};
