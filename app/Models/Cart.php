<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Model;

    class Cart extends Model
    {
            protected $table = 'cart';

        protected $fillable = [
            
            'product_id',
            'customer_id',           
            'quantity',
            'shop_id',
            'created_at',
            'updated_at',                        
        ];
        public function product()
    {
        return $this->belongsTo(Product::class);
    }
    }
