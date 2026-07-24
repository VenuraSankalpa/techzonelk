@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto bg-white dark:bg-cardbg p-8 rounded-2xl shadow-lg border border-gray-100 dark:border-gray-800">
        <h2 class="text-2xl font-bold mb-6 text-gray-900 dark:text-white">Edit Product: {{ $product->name }}</h2>

        <form action="{{ route('admin.products.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-400 mb-2">Category</label>
                    <select name="category_id" class="w-full bg-gray-50 dark:bg-darkbg border border-gray-200 dark:border-gray-700 rounded-xl p-3 text-gray-900 dark:text-white focus:border-primary focus:outline-none">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-400 mb-2">Product Name</label>
                    <input type="text" name="name" value="{{ $product->name }}" class="w-full bg-gray-50 dark:bg-darkbg border border-gray-200 dark:border-gray-700 rounded-xl p-3 text-gray-900 dark:text-white focus:border-primary focus:outline-none">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 dark:text-gray-400 mb-2">Price (Rs)</label>
                        <input type="number" name="price" value="{{ $product->price }}" class="w-full bg-gray-50 dark:bg-darkbg border border-gray-200 dark:border-gray-700 rounded-xl p-3 text-gray-900 dark:text-white focus:border-primary focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 dark:text-gray-400 mb-2">Stock</label>
                        <input type="number" name="stock" value="{{ $product->stock }}" class="w-full bg-gray-50 dark:bg-darkbg border border-gray-200 dark:border-gray-700 rounded-xl p-3 text-gray-900 dark:text-white focus:border-primary focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="flex items-center gap-2 text-sm font-bold text-gray-700 dark:text-gray-400 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ $product->is_active ? 'checked' : '' }} class="w-5 h-5 accent-primary">
                        Product is Active (Show on site)
                    </label>
                </div>

                <button type="submit" class="w-full bg-primary hover:bg-secondary text-white font-bold p-3 rounded-xl transition">
                    Update Product
                </button>
            </div>
        </form>
    </div>
</div>
@endsection