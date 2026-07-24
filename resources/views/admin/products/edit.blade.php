@extends('layouts.admin')
@section('content')
<div class="container mx-auto px-4 py-8 mt-20">
<div class="max-w-2xl mx-auto bg-white dark:bg-cardbg p-8 rounded-2xl shadow-lg border border-gray-100 dark:border-gray-800">
<h2 class="text-2xl font-bold mb-6 text-gray-900 dark:text-white">Edit Product: {{ $product->name }}</h2>
<form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
@csrf
@method('PUT')
<div class="space-y-4">
<div>
<label class="block text-sm font-bold text-gray-700 dark:text-gray-400 mb-2">Category</label>
<select name="category_id" class="w-full bg-gray-50 dark:bg-darkbg border border-gray-200 dark:border-gray-700 rounded-xl p-3 text-gray-900 dark:text-white focus:border-primary focus:outline-none">
@foreach($categories as $category)
<option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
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
<label class="block text-sm font-bold text-gray-700 dark:text-gray-400 mb-2">Description</label>
<textarea name="description" rows="3" class="w-full bg-gray-50 dark:bg-darkbg border border-gray-200 dark:border-gray-700 rounded-xl p-3 text-gray-900 dark:text-white focus:border-primary focus:outline-none">{{ $product->description }}</textarea>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
<div>
<label class="block text-sm font-bold text-gray-700 dark:text-gray-400 mb-2">Add New Images (Optional)</label>
<input type="file" name="images[]" multiple accept="image/*" class="w-full bg-gray-50 dark:bg-darkbg border border-gray-200 dark:border-gray-700 rounded-xl p-2 text-gray-900 dark:text-white focus:border-primary focus:outline-none">
</div>
<div>
<label class="block text-sm font-bold text-gray-700 dark:text-gray-400 mb-2">Technical Specifications</label>
@php
    $specString = '';
    $specs = is_string($product->specifications) ? json_decode($product->specifications, true) : $product->specifications;
    if(is_array($specs)) {
        foreach($specs as $k => $v) {
            $specString .= $k . ': ' . $v . "\n";
        }
    }
@endphp
<textarea name="specifications" rows="4" class="w-full bg-gray-50 dark:bg-darkbg border border-gray-200 dark:border-gray-700 rounded-xl p-3 text-gray-900 dark:text-white focus:border-primary focus:outline-none">{{ trim($specString) }}</textarea>
<p class="text-xs text-gray-500 mt-1">Format: Key: Value (One per line)</p>
</div>
</div>
<div>
<label class="flex items-center gap-2 text-sm font-bold text-gray-700 dark:text-gray-400 cursor-pointer">
<input type="checkbox" name="is_active" value="1" {{ $product->is_active ? 'checked' : '' }} class="w-5 h-5 accent-primary"> Product is Active</label>
</div>
        <button type="submit" class="w-full bg-primary hover:bg-secondary text-white font-bold p-3 rounded-xl transition">Update Product</button>
    </div>
</form>

<hr class="my-8 border-gray-200 dark:border-gray-800">

<h3 class="text-xl font-bold mb-4 text-gray-900 dark:text-white">Existing Images</h3>
<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    @foreach($product->images as $image)
    <div class="relative group rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-darkbg p-2">
        <img src="{{ asset('storage/' . $image->image_path) }}" alt="Product Image" class="w-full h-32 object-cover rounded-lg">
        <form action="{{ route('admin.products.image.delete', $image->id) }}" method="POST" class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity" onsubmit="return confirm('Are you sure you want to delete this image?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white w-8 h-8 rounded-full flex items-center justify-center shadow-lg">
                <i class="fa-solid fa-trash text-sm"></i>
            </button>
        </form>
    </div>
    @endforeach
</div>

</div>
</div>
@endsection
