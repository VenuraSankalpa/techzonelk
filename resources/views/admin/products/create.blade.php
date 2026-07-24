@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-3xl mt-10 min-h-[70vh]">
    <h1 class="text-3xl font-black mb-6 text-gray-900 dark:text-white">Add New Product</h1>
    
    <div class="bg-white dark:bg-cardbg p-8 rounded-2xl border border-gray-100 dark:border-gray-800 shadow-xl">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-400 mb-2">Product Name</label>
                    <input type="text" name="name" required class="w-full bg-gray-50 dark:bg-darkbg border border-gray-200 dark:border-gray-700 rounded-xl p-3 text-gray-900 dark:text-white focus:border-primary focus:outline-none" placeholder="e.g. Asus ROG Strix G15">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-400 mb-2">Category</label>
                    <select name="category_id" required class="w-full bg-gray-50 dark:bg-darkbg border border-gray-200 dark:border-gray-700 rounded-xl p-3 text-gray-900 dark:text-white focus:border-primary focus:outline-none">
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-400 mb-2">Price (Rs.)</label>
                    <input type="number" name="price" required min="0" class="w-full bg-gray-50 dark:bg-darkbg border border-gray-200 dark:border-gray-700 rounded-xl p-3 text-gray-900 dark:text-white focus:border-primary focus:outline-none" placeholder="250000">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-400 mb-2">Stock Quantity</label>
                    <input type="number" name="stock" required min="0" class="w-full bg-gray-50 dark:bg-darkbg border border-gray-200 dark:border-gray-700 rounded-xl p-3 text-gray-900 dark:text-white focus:border-primary focus:outline-none" placeholder="10">
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 dark:text-gray-400 mb-2">Description</label>
                <textarea name="description" rows="4" class="w-full bg-gray-50 dark:bg-darkbg border border-gray-200 dark:border-gray-700 rounded-xl p-3 text-gray-900 dark:text-white focus:border-primary focus:outline-none" placeholder="Product details..."></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-400 mb-2">Product Images (Multiple allowed)</label>
                    <input type="file" name="images[]" multiple required accept="image/*" class="w-full bg-gray-50 dark:bg-darkbg border border-gray-200 dark:border-gray-700 rounded-xl p-2 text-gray-900 dark:text-white focus:border-primary focus:outline-none">
                    <p class="text-xs text-gray-500 mt-1">First image will be the main image.</p>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-400 mb-2">Technical Specifications</label>
                    <textarea name="specifications" rows="4" class="w-full bg-gray-50 dark:bg-darkbg border border-gray-200 dark:border-gray-700 rounded-xl p-3 text-gray-900 dark:text-white focus:border-primary focus:outline-none" placeholder="Processor: Intel i7&#10;RAM: 16GB&#10;Storage: 1TB SSD"></textarea>
                    <p class="text-xs text-gray-500 mt-1">Format: Key: Value (One per line)</p>
                </div>
            </div>

            <div class="flex items-center mt-2">
                <input type="checkbox" name="is_active" id="is_active" checked class="w-5 h-5 text-primary bg-gray-100 border-gray-300 rounded focus:ring-primary">
                <label for="is_active" class="ml-2 text-sm font-bold text-gray-700 dark:text-gray-400">Active (Show on website)</label>
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-primary to-secondary text-white font-bold py-4 rounded-xl mt-4 hover:-translate-y-1 transition-transform">
                Save Product
            </button>
        </form>
    </div>
</div>
@endsection
