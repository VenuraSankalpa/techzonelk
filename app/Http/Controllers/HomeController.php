<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Fetch real products from the database for the Top Selling section
        $topSellingProducts = \App\Models\Product::with(['images', 'category'])
            ->where('is_active', true)
            ->inRandomOrder() // Could be ordered by actual sales if we had a sales count column
            ->take(8)
            ->get();

        return view('home', compact('topSellingProducts'));
    }
}