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
        Schema::create('topups', function (Blueprint $table) {
            $table->id();
            // 1. استبدال user_id بـ wallet_id لربط الشحن بالمحفظة
            $table->foreignId('wallet_id')->constrained('wallets')->onDelete('cascade');
            
            $table->decimal('amount', 15, 2);
            
            $table->string('status')->default('pending'); // pending, approved, rejected
            
            // 2. إضافة حقل مسار صورة الإيصال
            $table->string('receipt_path')->nullable(); 
            
            // 3. إضافة حقل الملاحظات
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('topups');
    }
};