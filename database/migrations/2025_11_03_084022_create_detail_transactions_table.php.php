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
        Schema::create('detail_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained()->onDelete('cascade'); 
            
            // MODIFIKASI: Mendefinisikan kolom dan Foreign Key secara eksplisit
            $table->unsignedBigInteger('product_id'); // Buat kolom product_id
            $table->foreign('product_id') // Definisikan Foreign Key
                ->references('product_id') // MEREFERENSI kolom product_id di tabel products
                ->on('products')
                ->onDelete('restrict'); 

            // Pastikan category_id di tabel products juga didefinisikan sebagai FK
            // $table->foreignId('category_id')->constrained('categories', 'category_id');
            
            $table->unsignedSmallInteger('quantity');
            $table->decimal('price_at_sale', 10, 0); 
            $table->json('topping_details')->nullable();
            $table->decimal('item_total', 10, 0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_transactions');
    }
};