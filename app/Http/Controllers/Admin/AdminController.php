<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        
        $todaySales = Order::whereDate('created_at', Carbon::today())->sum('total_amount');
        
        
        $weeklySales = Order::whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->sum('total_amount');
        
        
        $monthlySales = Order::whereMonth('created_at', Carbon::now()->month)->sum('total_amount');
        
        
        $totalProducts = Product::count();

        
        $recentOrders = Order::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('todaySales', 'weeklySales', 'monthlySales', 'totalProducts', 'recentOrders'));
    }
}