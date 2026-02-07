<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class vendor extends Model
{
    protected $fillable = 
    [
       'name',
       'location',
       'account_no',
       'phone',
       'status',
       'account_number',
       'addhar_number',
    ];
}
