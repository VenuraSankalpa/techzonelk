@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-2xl mt-10 min-h-[70vh]">
    <h1 class="text-3xl font-black mb-6 text-gray-900 dark:text-white">Add New Category</h1>
    
    <div class="bg-white dark:bg-cardbg p-8 rounded-2xl border border-gray-100 dark:border-gray-800 shadow-xl">
        <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
                            <div>
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-400 mb-2">Product Image (පින්තූරය)</label>
                    <input type="file" name="image" required class="w-full bg-gray-50 dark:bg-darkbg border border-gray-200 dark:border-gray-700 rounded-xl p-2 text-gray-900 dark:text-white focus:border-primary focus:outline-none">
                </div>
            
            <div>
                <label class="block text-sm font-bold text-gray-700 dark:text-gray-400 mb-2">Category Name</label>
                <input type="text" name="name" required class="w-full bg-gray-50 dark:bg-darkbg border border-gray-200 dark:border-gray-700 rounded-xl p-3 text-gray-900 dark:text-white focus:border-primary focus:outline-none" placeholder="e.g. Gaming Laptops">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 dark:text-gray-400 mb-2">Description</label>
                <textarea name="description" rows="3" class="w-full bg-gray-50 dark:bg-darkbg border border-gray-200 dark:border-gray-700 rounded-xl p-3 text-gray-900 dark:text-white focus:border-primary focus:outline-none" placeholder="Short description..."></textarea>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 dark:text-gray-400 mb-2">Category Image</label>
                <input type="file" name="image" class="w-full bg-gray-50 dark:bg-darkbg border border-gray-200 dark:border-gray-700 rounded-xl p-2 text-gray-900 dark:text-white">
            </div>

            <div class="flex items-center mt-2">
                <input type="checkbox" name="is_active" id="is_active" checked class="w-5 h-5 text-primary bg-gray-100 border-gray-300 rounded focus:ring-primary">
                <label for="is_active" class="ml-2 text-sm font-bold text-gray-700 dark:text-gray-400">Active (Show on website)</label>
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-primary to-secondary text-white font-bold py-4 rounded-xl mt-4 hover:-translate-y-1 transition-transform">
                Save Category
            </button>
        </form>
    </div>
</div>
@endsection
