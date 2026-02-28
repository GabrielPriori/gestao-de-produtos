<?php

namespace App\Service;
use App\Models\ProductDetail;
use App\Models\Product;
use App\Models\Variation;


class ProductService
{
    public function getAllProducts()
    {
        return ProductDetail::with(['products.primaryVariation', 'products.secondaryVariation', 'products'])->get();
    }

    public function getProductBySku($sku)
    {
        return ProductDetail::with(['products.primaryVariation', 'products.secondaryVariation', 'products'])->where('sku', $sku)->first();
    }

    public function getProductsByParentId($id_productparent)
    {
        return ProductDetail::with(['products.primaryVariation','products.secondaryVariation'])->where('id_product_parent', $id_productparent)->get();
    }
}