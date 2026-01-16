<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Model;

    class Account extends Model
    {
            protected $table = 'Account';

        protected $fillable = [
            'Amount',
            'vendor_id',
            'customer_id',
            'status',
            'created_at',
            'updated_at',
            
            

        ];
    }
