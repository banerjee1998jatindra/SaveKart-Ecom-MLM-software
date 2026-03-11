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
        Schema::create('memberships', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('plan_id');
            $table->string('plan_name');
            $table->decimal('invest_amount', 10, 2);
            $table->decimal('return_percentage', 5, 2)->default(0);
            $table->decimal('return_amonut', 10, 2)->default(0);
            $table->unsignedInteger('direct_register')->default(0);
            $table->text('description')->nullable();
            $table->foreignId('created_by_id')->constrained('users');
            $table->foreignId('updated_by_id')->nullable()->constrained('users');
            $table->enum('is_visible', ['active', 'inactive'])->default('active');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('memberships');
    }
};
