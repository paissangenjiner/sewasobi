<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'item_id',
        'start_date',
        'end_date',
        'total_price',
        'status'
    ];

    /**
     * Relasi: Transaksi ini dilakukan oleh seorang User (Penyewa)
     */
    public function renter()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi: Transaksi ini menyewa satu Item tertentu
     */
    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}