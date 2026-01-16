<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Model;

    class Delivery_boys extends Model
    {
            protected $table = 'delivery_boys';

        protected $fillable = [
            'name',
            'number',
            'email',
            'vehicle_type',
            'vehicle_number',
            'is_active',
        ];
    }
