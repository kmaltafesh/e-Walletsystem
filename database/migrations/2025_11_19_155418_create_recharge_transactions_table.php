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
  Schema::create('recharge_transactions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('topup_id')->constrained()->onDelete('cascade');
    $table->foreignId('agent_id')->constrained('users'); // الوكيل
    $table->decimal('approved_amount', 15, 2);
    $table->string('status')->default('approved'); // approved/rejected
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recharge_transactions');
    }
};
