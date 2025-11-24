<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id_product';
    public $incrementing = true;
    protected $keyType = 'int';
    
    protected $fillable = [
        'name',
        'image',
        'description',
        'price',
        'stock',
        'sold',
        'ram',
        'memory',
        'color',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
        'sold' => 'integer',
    ];
    
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'product_id', 'id_product');
    }
}
