<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Item extends Model
{
    use HasFactory;

    // Nama tabel yang digunakan model ini
    protected $table = 'items';

    // Kolom yang boleh diisi secara massal (Mass Assignment)
    protected $fillable = [
        'user_id',
        'category_id',
        'name',
        'price_per_day',
        'description',
        'image',
        'status'
    ];

    /**
     * RELASI: Item dimiliki oleh seorang User (Owner)
     */
    public function owner()
    {
        // Menghubungkan user_id di tabel items ke id di tabel users
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * RELASI: Item termasuk dalam satu kategori
     */
    public function category()
    {
        // Menghubungkan category_id di tabel items ke id di tabel categories
        return $this->belongsTo(Category::class);
    }
}