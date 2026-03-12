<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class AdminController extends Controller
{
    public function number_of_products() {
        $numberOfProducts = Product::count();
        return response()->json(
            [
                'numberOfProducts'=>$numberOfProducts
            ],
            200
        );
    }

    //ارباح من المنتجات
    public function totalRevenue() {
        $totalRevenue = Product::get()->sum(function($product) {
            return $product->price * $product->quantity;
        });
        return response()->json(
            [
                'totalRevenue'=>$totalRevenue
            ],
            200
        );
    }
}
