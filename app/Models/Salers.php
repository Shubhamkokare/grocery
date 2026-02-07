<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Model;

    class Salers extends Model
    {
            protected $table = 'salers';

        protected $fillable = [
            'seler_name',
            'number',
            'address',
            'status',
            'created_at',
            'updated_at',  
             'account_number',
            'addhar_number',                  
        ];
    }
