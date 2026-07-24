@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 mt-10 min-h-[70vh]">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-black text-gray-900 dark:text-white">Products</h1>
        <a href="{{ route('admin.products.create') }}" class="bg-primary text-white px-6 py-2 rounded-lg font-bold hover:bg-secondary transition">
            + Add New Product
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-500/20 border border-green-500 text-green-500 p-4 rounded-xl mb-6 font-bold">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white dark:bg-cardbg rounded-2xl border border-gray-100 dark:border-gray-800 shadow-xl overflow-hidden p-6">
        <table class="w-full text-left text-gray-900 dark:text-white">
            <thead class="border-b border-gray-200 dark:border-gray-700 text-gray-500">
                <tr>
                    <th class="p-3">ID</th>
                    <th class="p-3">Name</th>
                    <th class="p-3">Category</th>
                    <th class="p-3">Price</th>
                    <th class="p-3">Stock</th>
                    <th class="p-3">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr class="border-b border-gray-100 dark:border-gray-800/50">
                    <td class="p-3">{{ $product->id }}</td>
                    <td class="p-3 font-bold">{{ $product->name }}</td>
                    <td class="p-3">{{ $product->category ? $product->category->name : 'N/A' }}</td>
                    <td class="p-3 text-primary font-bold">Rs. {{ number_format($product->price, 2) }}</td>
                    <td class="p-3">{{ $product->stock }}</td>
                    <td class="p-3">
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $product->is_active ? 'bg-green-500/20 text-green-500' : 'bg-red-500/20 text-red-500' }}">
                            {{ $product->is_active ? 'Active' : 'Hidden' }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection