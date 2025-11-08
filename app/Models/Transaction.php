<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\DetailTransaction;
use App\Models\BillingRecord; // Pastikan ini diimpor jika digunakan di relasi

class Transaction extends Model
{
    use HasFactory;

    // 🔥 PERBAIKAN: Menambahkan 'name' ke dalam $fillable
    // Ini mengizinkan kolom 'name' diisi saat menggunakan Model::create()
    protected $fillable = [
        'total_amount',
        'subtotal_items',
        'service_fee',
        'payment_method',
        'status',
    ];

    // Relasi ke detail transaksi
    public function detailTransactions()
    {
        return $this->hasMany(DetailTransaction::class);
    }
    
    // Relasi ke billing record (untuk Pay Later)
    public function billingRecord()
    {
        return $this->hasOne(BillingRecord::class);
    }
}