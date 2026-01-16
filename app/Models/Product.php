<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable =[ 
    'name',
    'price',
    'image',
    'quantity',
    'status',
    'category_id',
    'discription',
    'mrp', 
    'most',
    'updated_at',
    'created_at',
    'vendor_id',
    ];
        
public function carts()
    {
        return $this->hasMany(Cart::class);
    }
    public function shop()
    {
        return $this->belongsTo(shop::class);
    }
}
