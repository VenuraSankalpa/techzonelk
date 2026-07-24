<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    
    public function index()
    {
        
        $products = Product::with('category')->get();
        return view('admin.products.index', compact('products'));
    }

    
    public function outOfStock()
    {
        $products = Product::with('category')->where('stock', 0)->get();
        return view('admin.products.out-of-stock', compact('products'));
    }

    
    public function create()
    {
        
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    
    
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048', 
            'specifications' => 'nullable|string',
        ]);

        
        $specs = [];
        if ($request->specifications) {
            $lines = explode("\n", $request->specifications);
            foreach ($lines as $line) {
                $line = trim($line);
                if (!empty($line)) {
                    if (strpos($line, ':') !== false) {
                        list($key, $value) = explode(':', $line, 2);
                        $specs[trim($key)] = trim($value);
                    } else {
                        
                        $specs[$line] = '';
                    }
                }
            }
        }

        $product = Product::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name . '-' . uniqid()),
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'specifications' => json_encode($specs),
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_main' => $index === 0, 
                ]);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Product Created Successfully!');
    }
        
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = \App\Models\Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    
    public function update(\Illuminate\Http\Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048', 
            'specifications' => 'nullable|string',
        ]);

        
        $specs = [];
        if ($request->specifications) {
            $lines = explode("\n", $request->specifications);
            foreach ($lines as $line) {
                $line = trim($line);
                if (!empty($line)) {
                    if (strpos($line, ':') !== false) {
                        list($key, $value) = explode(':', $line, 2);
                        $specs[trim($key)] = trim($value);
                    } else {
                        
                        $specs[$line] = '';
                    }
                }
            }
        }

        $product->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'specifications' => json_encode($specs),
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        
        if ($request->hasFile('images')) {
            $existingCount = $product->images()->count();
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_main' => ($existingCount === 0 && $index === 0), 
                ]);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Product Updated Successfully!');
    }

    
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        
        
        foreach($product->images as $image) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($image->image_path);
        }
        
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product Deleted Successfully!');
    }

    public function deleteImage($id)
    {
        $image = ProductImage::findOrFail($id);
        
        \Illuminate\Support\Facades\Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return back()->with('success', 'Image deleted successfully!');
    }
}
