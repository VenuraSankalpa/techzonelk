@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-8 mt-10 min-h-[70vh]">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-black text-gray-900 dark:text-white">Out of Stock Products <span class="bg-red-500 text-white text-sm px-3 py-1 rounded-full align-middle ml-2">{{ $products->count() }}</span></h1>
        <a href="{{ route('admin.products.index') }}" class="bg-gray-500/20 text-gray-500 px-6 py-2 rounded-lg font-bold hover:bg-gray-500 hover:text-white transition">
            <i class="fa-solid fa-arrow-left"></i> Back to Products
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-500/20 border border-green-500 text-green-500 p-4 rounded-xl mb-6 font-bold">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white dark:bg-cardbg rounded-2xl border border-gray-100 dark:border-gray-800 shadow-xl overflow-hidden p-6">
        @if($products->count() > 0)
            <table class="w-full text-left text-gray-900 dark:text-white">
                <thead class="border-b border-gray-200 dark:border-gray-700 text-gray-500">
                    <tr>
                        <th class="py-3 px-4 font-bold">Product</th>
                        <th class="py-3 px-4 font-bold">Category</th>
                        <th class="py-3 px-4 font-bold">Price</th>
                        <th class="py-3 px-4 font-bold text-center">Stock</th>
                        <th class="py-3 px-4 font-bold text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr class="border-b border-gray-100 dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-darkbg/50 transition">
                        <td class="py-4 px-4 font-bold">{{ $product->name }}</td>
                        <td class="py-4 px-4">{{ $product->category->name }}</td>
                        <td class="py-4 px-4 font-bold text-primary">Rs {{ number_format($product->price, 2) }}</td>
                        <td class="py-4 px-4 text-center">
                            <span class="bg-red-500/20 text-red-500 px-3 py-1 rounded-full text-xs font-bold">0 In Stock</span>
                        </td>
                        <td class="py-4 px-4 text-center">
                            
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="bg-blue-500/20 text-blue-500 hover:bg-blue-500 hover:text-white px-3 py-1 rounded-lg transition font-bold text-sm">
                                <i class="fa-solid fa-pen"></i> Update Stock
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="text-center py-12">
                <i class="fa-solid fa-check-circle text-6xl text-green-500 mb-4 opacity-50"></i>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white">All Good!</h3>
                <p class="text-gray-500 mt-2">There are currently no products out of stock.</p>
            </div>
        @endif
    </div>
</div>
@endsection
