@extends('layouts.app')

@section('content')

<div class="bg-white dark:bg-[#0b0b14] border-b border-gray-100 dark:border-gray-800 pt-12 pb-10">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl font-black text-gray-900 dark:text-white mb-8 uppercase tracking-wider">
            @if(request('search')) 
                Search Results for "{{ request('search') }}"
            @else
                {{ $categorySlug == 'all' ? 'All Products' : ucfirst(str_replace('-', ' ', $categorySlug)) }}
            @endif
        </h1>
        
        <!--get-->
        <form action="{{ route('shop.index', ['category' => $categorySlug]) }}" method="GET" class="max-w-xl mx-auto flex items-center bg-gray-100 dark:bg-gray-800 rounded-full px-6 py-2.5 border border-transparent focus-within:border-primary/50 transition-colors shadow-sm">
            <i class="fa-solid fa-magnifying-glass text-gray-500 dark:text-gray-400 text-lg"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search for products..." class="bg-transparent border-none focus:outline-none ml-4 text-gray-700 dark:text-gray-300 w-full text-lg">
            <button type="submit" class="bg-primary hover:bg-secondary text-white px-6 py-2 rounded-full font-bold transition-colors ml-2 text-sm">Search</button>
        </form>
    </div>
</div>

<div class="container mx-auto px-4 py-12 flex flex-col lg:flex-row gap-8 min-h-[50vh]">
    
    
    <div class="w-full lg:w-1/4">
        <div class="bg-white dark:bg-cardbg rounded-2xl p-6 border border-gray-100 dark:border-gray-800 sticky top-24">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Categories</h3>
            <div class="flex flex-col gap-2">
                <a href="{{ route('shop.index', ['category' => 'all']) }}" class="px-4 py-3 rounded-xl text-gray-600 dark:text-gray-300 hover:bg-primary/10 hover:text-primary transition font-medium {{ $categorySlug == 'all' ? 'bg-primary/10 text-primary border-l-4 border-primary' : '' }}">All Products</a>
                
                @foreach($categories as $cat)
                    <a href="{{ route('shop.index', ['category' => $cat->slug]) }}" class="px-4 py-3 rounded-xl text-gray-600 dark:text-gray-300 hover:bg-primary/10 hover:text-primary transition font-medium {{ $categorySlug == $cat->slug ? 'bg-primary/10 text-primary border-l-4 border-primary' : '' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    
    <div class="w-full lg:w-3/4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            
            @if($products->count() > 0)
                @foreach($products as $product)
                    
                    @include('partials.product-card', [
                        'id' => $product->id, 
                        'title' => $product->name, 
                        'category' => $product->category ? $product->category->name : 'Uncategorized', 
                        'price' => $product->price, 
                        'reviews' => rand(50, 150),
                        'image' => ($product->images && $product->images->count() > 0) ? asset('storage/' . $product->images->first()->image_path) : asset('assets/images/products/asus-tuf-a15.jpg'),
                        'isTopSelling' => false
                    ])
                @endforeach
            @else
                <div class="col-span-full py-12 text-center">
                    <i class="fa-solid fa-box-open text-4xl text-gray-400 mb-4"></i>
                    <h3 class="text-xl font-bold text-gray-500">No products found.</h3>
                </div>
            @endif

        </div>
    </div>
</div>
@endsection