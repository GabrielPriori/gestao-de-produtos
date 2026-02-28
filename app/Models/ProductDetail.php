<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductDetail extends Model
{

    use HasFactory;

    protected $table = 'product_detail';
    
    protected $fillable = [
        'id_product_parent',
        'title',
        'description',
        'category',
        'brand',
        'height',
        'width',
        'weight',
        'profundity',
        'wheight'
    ];

    public function products()
    {
        return $this->hasMany(Product::class, 'id_parent', 'id_product_parent');
    }
}