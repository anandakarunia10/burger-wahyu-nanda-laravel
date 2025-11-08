<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'product_id',
        'quantity',
        'price_at_sale',
        'topping_details',
        'item_total',
    ];

    // WAJIB: Casting kolom JSON
    protected $casts = [
        'topping_details' => 'array', 
    ];

    // Relasi Many-to-One ke Transaction
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
    
    // Relasi Many-to-One ke Product
    public function product()
    {
        // Asumsi Model Product Anda bernama 'Product'
        return $this->belongsTo(Product::class, 'product_id', 'product_id'); 
    }
}