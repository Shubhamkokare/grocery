<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Zone extends Model
{
        protected $table ='zone';

    protected $fillable = [
        'name',
        'status',
        'polygon',
        'latitude',
        'longitude'
        
        ];
    protected $casts = [
    'polygon' => 'array',
];

}