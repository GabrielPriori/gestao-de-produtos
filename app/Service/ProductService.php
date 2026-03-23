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
        return ProductDetail::with(['products.primaryVariation', 'products.secondaryVariation', 'products'])->whereHas('products', function ($query) use ($sku) {
            $query->where('sku', $sku);
        })->first();
    }

    public function getProductsByParentId($id_productparent)
    {
        return ProductDetail::with(['products.primaryVariation','products.secondaryVariation'])->where('id_product_parent', $id_productparent)->get();
    }

    public function createProduct($data)
    {

        foreach ($data['skus'] as $productData) {
            Product::create([
                'id_parent' => $data['product_detail']['id_product_parent'],
                'sku' => $productData['sku'],
                'status' => $productData['status'],
                'stock' => $productData['stock'] ?? null,
                'price' => $productData['price'] ?? null,
                'id_primary_variation' => $productData['id_primary_variation'] ?? null,
                'id_secundary_variation' => $productData['id_secundary_variation'] ?? null
            ]);
        }

        $productDetail = ProductDetail::create([
            'id_product_parent' => $data['product_detail']['id_product_parent'],
            'title' => $data['product_detail']['title'],
            'description' => $data['product_detail']['description'] ?? null,
            'category' => $data['product_detail']['category'] ?? null,
            'brand' => $data['product_detail']['brand'] ?? null,
            'height' => $data['product_detail']['height'] ?? null,
            'width' => $data['product_detail']['width'] ?? null,
            'profundity' => $data['product_detail']['profundity'] ?? null,
            'weight' => $data['product_detail']['weight'] ?? null
        ]);

        return $productDetail;
    }
}