<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Model;

    class Stock extends Model
    {
            protected $table = 'Stock';

        protected $fillable = [
            'saler_id',
            'material_id',
            'total',
            'quantity',
            'created_at',
            'updated_at',
            'shop_id',
            'quantity_product',                   
        ];
            public function saler()
    {
        return $this->belongsTo(Salers::class, 'saler_id'); 
        // change User to Saler model if you have one
    }

    public function material()
    {
        return $this->belongsTo(RawMaterials::class, 'material_id');
    }
    public function shop()
{
    return $this->belongsTo(Shop::class);
}
    }
