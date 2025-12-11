<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $usersCount = User::count();
        $productsCount = Product::count();
        $ordersCount = Order::count();
        $recentOrders = Order::with('user')->latest()->take(8)->get();
        return view('admin.dashboard', compact('usersCount','productsCount','ordersCount','recentOrders'));
    }
}
