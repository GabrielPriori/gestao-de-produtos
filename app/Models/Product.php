<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $table = 'product';
    public $timestamps = true;

    protected $fillable = [
        'id',
        'id_parent',
        'sku',
        'status',
        'stock',
        'price',
        'id_primary_variation',
        'id_secundary_variation'
    ];

    protected $hidden = [
        'id',
        'id_parent',
        'id_primary_variation',
        'id_secundary_variation'
    ];

    public function productDetail()
    {
        return $this->belongsTo(ProductDetail::class, 'id_parent', 'id_product_parent');
    }

    public function primaryVariation()
    {
        return $this->belongsTo(Variation::class, 'id_primary_variation');
    }

    public function secondaryVariation()
    {
        return $this->belongsTo(Variation::class, 'id_secundary_variation');
    }

}