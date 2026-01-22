<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;


   class Zone extends Model
{
    protected $fillable = [
        'name',
        'shop_id',
        'status',
        'polygon',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'polygon' => 'array',
    ];

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }
}

