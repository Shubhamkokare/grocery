<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    protected $table = 'Account';

    protected $fillable = [
        'amount',
        'vendor_id',
        'saler_id',
        'delivery_boy_id',
        'created_at',
        'updated_at',
        'payment_type',



    ];
    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
    public function delivery_boy()
    {
        return $this->belongsTo(Delivery_boys::class);
    }
    public function salers()
    {
        return $this->belongsTo(Salers::class,'saler_id');
    }

}
