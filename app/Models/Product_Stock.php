<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product_Stock extends Model
{
    protected $fillable =[ 
    'raw_id',
    'shop_id',    
    'quantity',       
    'updated_at',
     'created_at',
    'product_id',
    ];
        
public function carts()
    {
        return $this->hasMany(Cart::class);
    }
    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }
    public function material()
{
    return $this->belongsTo(RawMaterials::class,'raw_id');
}

public function product()
{
    return $this->belongsTo(Product::class);
}
}
