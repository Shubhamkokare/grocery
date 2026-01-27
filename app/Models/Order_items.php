<?php
 namespace App\Models;

 use Illuminate\Database\Eloquent\Model;
  
 class Order_items extends Model
 {
    protected $table ='order_items';
    protected $fillable =
    [
         'order_id',
         'product_id',
         'price',
         'quantity',
         'total',
    ];
    public function product()
{
    return $this->belongsTo(Product::class);
}
public function order()
    {
        return $this->belongsTo(Order::class);
    }
   

 }