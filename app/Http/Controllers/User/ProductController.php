<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::paginate(12);
        return view('user.product_index', compact('products'));
    }

    public function show(Product $product)
    {
        return view('user.product_show', compact('product'));
    }
}
