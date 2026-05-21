<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Data\ErpData;

class ProductController extends Controller
{
    // GET /api/products
    public function index()
    {
        return response()->json(
            ErpData::getProducts()
        );
    }

    // GET /api/products/{id}
    public function show($id)
    {
        $products = ErpData::getProducts();

        foreach ($products as $product) {

            if ($product['id'] == $id) {

                return response()->json($product);

            }
        }

        return response()->json([
            'message' => 'Product not found'
        ], 404);
    }

    // GET /api/products/search?name=mouse
    public function search(Request $request)
    {
        $name = strtolower($request->name);

        $products = ErpData::getProducts();

        $result = [];

        foreach ($products as $product) {

            if (strtolower($product['name']) == $name) {

                $result[] = $product;

            }
        }

        return response()->json($result);
    }

    // GET /api/products/filter-stock?stock=20
    public function filterStock(Request $request)
    {
        $stock = $request->stock;

        $products = ErpData::getProducts();

        $result = [];

        foreach ($products as $product) {

            if ($product['stock'] > $stock) {

                $result[] = $product;

            }
        }

        return response()->json($result);
    }

    // GET /api/products/category/{category}?min_price=500000
    public function category(Request $request, $category)
    {
        $minPrice = $request->min_price;

        $products = ErpData::getProducts();

        $result = [];

        foreach ($products as $product) {

            if (
                strtolower($product['category']) == strtolower($category)
                &&
                $product['price'] >= $minPrice
            ) {

                $result[] = $product;

            }
        }

        return response()->json($result);
    }

    // GET /api/products/max-price
    public function maxPrice()
    {
        $products = ErpData::getProducts();

        $maxProduct = $products[0];

        foreach ($products as $product) {

            if ($product['price'] > $maxProduct['price']) {

                $maxProduct = $product;

            }
        }

        return response()->json($maxProduct);
    }

    // GET /api/products/min-stock
    public function minStock()
    {
        $products = ErpData::getProducts();

        $minProduct = $products[0];

        foreach ($products as $product) {

            if ($product['stock'] < $minProduct['stock']) {

                $minProduct = $product;

            }
        }

        return response()->json($minProduct);
    }
}