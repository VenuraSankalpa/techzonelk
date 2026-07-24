<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Carbon\Carbon;

class OrderController extends Controller
{
    public function index()
    {
        
        $orders = Order::with(['user', 'payment'])->latest()->paginate(15);
        
        
        $startOfWeek = Carbon::now()->subDays(7)->startOfDay();
        $endOfWeek = Carbon::now()->endOfDay();
        
        $weeklySalesCount = Order::whereBetween('created_at', [$startOfWeek, $endOfWeek])->count();
        $weeklySalesTotal = Order::whereBetween('created_at', [$startOfWeek, $endOfWeek])->sum('total_amount');

        return view('admin.orders.index', compact('orders', 'weeklySalesCount', 'weeklySalesTotal'));
    }

    public function show($id)
    {
        
        $order = Order::with(['user', 'items.product', 'payment'])->findOrFail($id);
        
        return view('admin.orders.show', compact('order'));
    }
}
