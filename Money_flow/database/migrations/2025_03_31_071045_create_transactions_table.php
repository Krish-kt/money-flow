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
            $table->date('date'); // Column for the transaction date
            $table->string('category'); // Column for the transaction category
            $table->decimal('amount', 10, 2); // Column for the transaction amount
            $table->enum('type', ['income', 'expense']); // Column for the transaction type
            $table->string('payment_method')->default('Cash'); // Column for the payment method
            $table->timestamps(); // Created at and updated at timestamps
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