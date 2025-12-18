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
        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->constrained();
            $table->decimal('balance', 15, 2)->default(0);
            $table->string('currency', 3)->default('ILS'); // استخدم كود العملة القياسي (3 حروف)
            $table->boolean('is_primary')->default(false); // لتحديد المحفظة الرئيسية
            $table->string('status')->default('active');
            $table->softDeletes(); // مهم جداً: لا تحذف المحفظة فعلياً
            $table->timestamps();

            // منع تكرار نفس العملة للمستخدم الواحد
            $table->unique(['user_id', 'currency']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallets');
    }
};
