<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Variation extends Model
{
    
    use HasFactory;

    protected $table = 'variation';

    protected $fillable = [
        'id',
        'description'
    ];

    protected $hidden = [
        'id'
    ];

    public function productsPrimary()
    {
        return $this->hasMany(Product::class, 'id_primary_variation');
    }

    public function productsSecondary()
    {
        return $this->hasMany(Product::class, 'id_secundary_variation');
    }

}