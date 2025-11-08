<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BillingRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'due_date',
        'is_paid',
    ];

    // Relasi Many-to-One ke Transaction
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}