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
      Schema::create('recharge_points', function (Blueprint $table) {
    $table->id();
    $table->foreignId('agent_id')->nullable()->constrained('users');
    $table->string('name');
    $table->string('location')->nullable();
    $table->string('code')->unique();
    $table->decimal('balance', 15, 2)->default(0);
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recharge_points');
    }
};
