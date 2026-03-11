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
        Schema::create('recharges', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('type');
            $table->string('orderid')->unique();
            $table->string('txid')->nullable();
            $table->string('opid')->nullable();

            // Recharge details
            $table->string('number');
            $table->decimal('amount', 10, 2);

            // Status
            $table->enum('status', ['pending', 'success', 'failed'])->default('pending');

            $table->string('operator_code')->nullable();
            $table->string('circle_code')->nullable();
            $table->json('api_response')->nullable();

            $table->timestamps();

            $table->index('orderid');
            $table->index('txid');
            $table->index('number');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recharges');
    }
};
