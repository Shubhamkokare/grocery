<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'shop_id',
        'price',
        'mrp',
        'image',
        'quantity',
        'status',
        'category_id',
        'discription',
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
    public function material()
{
    return $this->belongsTo(RawMaterials::class);
}
 public function category()
{
    return $this->belongsTo(Category::class);
}

}
