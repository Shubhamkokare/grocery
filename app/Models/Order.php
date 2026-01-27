<?php
 namespace App\Models;
use Illuminate\Database\Eloquent\Model;

 class Order extends Model
 {
   protected $table='order';
   protected $fillable=
   [
       'customer_id',
       'shop_id',
       'subtotal',
       'delivery_charge',
       'gst_amount',
       'total_amount',
       'payment_method',
       'payment_status',
       'order_status',
       'address_id',
   ];
   public function items()
{
    return $this->hasMany(Order_items::class);
}

public function shop()
{
    return $this->belongsTo(Shop::class);
}
public function deliveryBoy()
    {
        return $this->belongsTo(Delivery_boys::class);
    }
     public function customer()
{
    return $this->belongsTo(Customer::class, 'customer_id');
}

 }