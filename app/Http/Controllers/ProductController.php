<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Variation;
use Illuminate\Http\Request;
use App\Service\ProductService;
use Exception;

class ProductController extends Controller
{

    public function __construct(){
        $this->productService = new ProductService();
    }

    public function index()
    {
        try {
            $products = $this->productService->getAllProducts();
            return response()->json(['success' => true, 'data' => $products], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    //buscar produto pela coluna sku
    public function showBySku($sku)
    {
        try {
            $product = $this->productService->getProductBySku($sku);
            if (!$product) {
                return response()->json(['success' => false, 'message' => 'Produto não encontrado'], 404);
            }
            return response()->json(['success' => true, 'data' => $product], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    //buscar produto por id_parent
    public function showByParentId($id_parent){
        try {
            $products = $this->productService->getProductsByParentId($id_parent);
            if ($products->isEmpty()) {
                return response()->json(['success' => false, 'message' => 'Produtos não encontrados'], 404);
            }
            return response()->json(['success' => true, 'data' => $products], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}