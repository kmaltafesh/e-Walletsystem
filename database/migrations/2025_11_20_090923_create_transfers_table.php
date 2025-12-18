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
      Schema::create('transfers', function (Blueprint $table) {
    $table->id();
    
    // نربط التحويل بالمحفظتين (المرسل والمستقبل)
    $table->foreignId('sender_wallet_id')->constrained('wallets');
    $table->foreignId('receiver_wallet_id')->constrained('wallets');
    
    $table->decimal('amount', 15, 2); // المبلغ المحول (للتوثيق)
    $table->string('status')->default('completed'); // حالة التحويل
    $table->text('note')->nullable(); // ملاحظات (مثلاً: "عشاء البارحة")
    
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transfers');
    }
};
