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
            $table->decimal('total_amount', 10, 0); // Total akhir (termasuk fee)
            $table->decimal('subtotal_items', 10, 0); // Subtotal barang (dasar + topping)
            $table->decimal('service_fee', 10, 0)->default(5000); 
            $table->string('payment_method'); // QRIS atau Pay-Later
            $table->string('status')->default('Pending'); // Pending/Completed/Failed
            $table->timestamps();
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