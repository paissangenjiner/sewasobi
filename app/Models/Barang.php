<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'items'; // sesuaikan dengan nama tabel kamu

    protected $fillable = [
        'name', 'category_id', 'price_per_day',
        'description', 'status', 'foto', 'user_id',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}