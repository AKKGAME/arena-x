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
    Schema::create('wallet_transactions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('type'); // 'deposit' or 'withdraw'
        $table->decimal('amount', 15, 2);
        $table->string('payment_method'); // KPay, Wave, etc.
        $table->string('phone_number')->nullable(); // User's phone
        $table->string('transaction_id')->nullable(); // Last 4 digits or Trans ID
        $table->string('receipt_image')->nullable(); // For Deposit Screenshot
        $table->string('status')->default('pending'); // pending, approved, rejected
        $table->text('admin_note')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallet_transactions');
    }
};
