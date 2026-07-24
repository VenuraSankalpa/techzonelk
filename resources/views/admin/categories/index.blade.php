@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-8 mt-10 min-h-[70vh]">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-black text-gray-900 dark:text-white">Categories</h1>
        <a href="{{ route('admin.categories.create') }}" class="bg-primary text-white px-6 py-2 rounded-lg font-bold hover:bg-secondary transition">
            + Add New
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
                    <th class="p-3">Actions</th>
                    <th class="p-3">ID</th>
                    <th class="p-3">Name</th>
                    <th class="p-3">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                <tr class="border-b border-gray-100 dark:border-gray-800/50">
                    <td class="p-3">{{ $category->id }}</td>
                    <td class="p-3 font-bold">{{ $category->name }}</td>
                    <td class="p-3">
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $category->is_active ? 'bg-green-500/20 text-green-500' : 'bg-red-500/20 text-red-500' }}">
                            {{ $category->is_active ? 'Active' : 'Hidden' }}
                        </span>
                    </td>
                    <td class="p-3 flex gap-2">
    
    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="bg-red-500/20 text-red-500 hover:bg-red-500 hover:text-white px-3 py-1 rounded-lg transition font-bold text-sm">
            <i class="fa-solid fa-trash"></i>
        </button>
    </form>
</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
