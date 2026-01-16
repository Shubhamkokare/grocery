<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class shop extends Model
{
   protected $fillable =
   [
       'vendor_id',
       'shop_name',
       'shop_address',
       'status',
   ];
   public function vendor()
{
    return $this->belongsTo(Vendor::class);
}
 public function product()
    {
        return $this->belongsTo(Product::class);
    }

}

