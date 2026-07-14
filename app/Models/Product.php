<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'sku',
        'stock',
        'price',
        'is_active',
        'user_id'
    ];

    public function owner()
    {
        return $this->belongsTo(User::class);
    }
}
