<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ShopController extends Controller
{
    
    public function index(Request $request, $categorySlug = 'all')
    {
        
       $categories = Category::all();

        
        $query = Product::with('category');

        
        if ($categorySlug !== 'all') {
            $category = Category::where('slug', $categorySlug)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        
        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $cleanTerm = strtolower(str_replace([' ', '-', '_'], '', $searchTerm)); 

            $mappedTerms = [$searchTerm]; // Start with the exact search term

            // Fuzzy mapping for common Singlish/misspelled words
            if (str_contains($cleanTerm, 'smart') || str_contains($cleanTerm, 'phon') || str_contains($cleanTerm, 'iophon') || str_contains($cleanTerm, 'ipon')) {
                $mappedTerms[] = 'Smartphones';
                $mappedTerms[] = 'Iphone';
                $mappedTerms[] = 'Phone';
            } 
            if (str_contains($cleanTerm, 'samsung') || str_contains($cleanTerm, 'samung')) {
                $mappedTerms[] = 'Samsung';
            }
            if (str_contains($cleanTerm, 'lap') || str_contains($cleanTerm, 'leptop')) {
                $mappedTerms[] = 'Laptop';
                $mappedTerms[] = 'Laptops';
            } 
            if (str_contains($cleanTerm, 'pc') || str_contains($cleanTerm, 'desktop') || str_contains($cleanTerm, 'gamingpc')) {
                $mappedTerms[] = 'PCs';
                $mappedTerms[] = 'PC';
                $mappedTerms[] = 'Desktop';
            } 
            if (str_contains($cleanTerm, 'keybord') || str_contains($cleanTerm, 'keyboard') || str_contains($cleanTerm, 'kibod')) {
                $mappedTerms[] = 'Keyboard';
                $mappedTerms[] = 'Keyboards';
            } 
            if (str_contains($cleanTerm, 'mouse') || str_contains($cleanTerm, 'mice') || str_contains($cleanTerm, 'mous')) {
                $mappedTerms[] = 'Mouse';
                $mappedTerms[] = 'Deathadder';
            } 
            if (str_contains($cleanTerm, 'hedpon') || str_contains($cleanTerm, 'headphon') || str_contains($cleanTerm, 'hedset') || str_contains($cleanTerm, 'headset')) {
                $mappedTerms[] = 'Headphone';
                $mappedTerms[] = 'Headphones';
                $mappedTerms[] = 'Headset';
                $mappedTerms[] = 'Kraken';
                $mappedTerms[] = 'Stinger';
            }
            if (str_contains($cleanTerm, 'ram') || str_contains($cleanTerm, 'memory')) {
                $mappedTerms[] = 'Ram';
                $mappedTerms[] = 'Memory';
                $mappedTerms[] = 'Ddr5';
                $mappedTerms[] = 'Ddr4';
            }

            $query->where(function($q) use ($mappedTerms) {
                foreach ($mappedTerms as $term) {
                    $q->orWhere('name', 'LIKE', "%{$term}%")
                      ->orWhereHas('category', function($q2) use ($term) {
                          $q2->where('name', 'LIKE', "%{$term}%");
                      });
                }
            });
        }

        
        $products = $query->latest()->get();

        return view('products', compact('products', 'categories', 'categorySlug'));
    }

    public function show($id)
    {
        $product = Product::with(['images', 'category', 'reviews.user'])->findOrFail($id);
        
        
        $averageRating = $product->reviews->avg('rating') ?? 0;
        
        
        $relatedProducts = Product::with('images')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('product-details', compact('product', 'averageRating', 'relatedProducts'));
    }
}