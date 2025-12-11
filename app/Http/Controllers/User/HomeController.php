<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Product::orderBy('created_at','desc')->take(8)->get();
        return view('user.home', compact('featured'));
    }

    public function dashboard()
    {
        // user landing/dashboard after login
        return view('dashboard');
    }
}
