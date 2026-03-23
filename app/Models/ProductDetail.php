<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductDetail extends Model
{

    use HasFactory;

    protected $table = 'product_detail';
    protected $hidden = ['id'];
    public $timestamps = true;
    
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
        'wheight',
        'created_at',
    ];

    public function products()
    {
        return $this->hasMany(Product::class, 'id_parent', 'id_product_parent');
    }
}