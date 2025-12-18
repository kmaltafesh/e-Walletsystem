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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('wallet_id')->constrained();
            $table->foreignId('related_wallet_id')->nullable()->constrained('wallets');

            $table->decimal('amount', 15, 2);
            $table->decimal('balance_after', 15, 2);

            $table->string('type'); // transfer, bill_payment, topup, refund

            // علاقة Polymorphic واحدة تكفي لربط Transaction بأي مصدر
            $table->nullableMorphs('reference'); // ينشئ reference_id و reference_type

            $table->string('status')->default('pending');
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['wallet_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
