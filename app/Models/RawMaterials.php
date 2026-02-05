<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Model;

    class RawMaterials extends Model
    {
            protected $table = 'rawmaterials';

        protected $fillable = [
            'name',
            'number',           
            'status',
            'created_at',
            'updated_at',                    
        ];
    }
