@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 mt-10 min-h-[70vh]">
    <h1 class="text-3xl font-black mb-8 text-gray-900 dark:text-white">My Orders</h1>

    @if(session('success'))
        <div class="bg-green-500/20 border border-green-500 text-green-500 p-4 rounded-xl mb-6 font-bold">
            {{ session('success') }}
        </div>
    @endif

    @if($orders->count() > 0)
        <div class="space-y-6">
            @foreach($orders as $order)
                <div class="bg-white dark:bg-cardbg rounded-2xl border border-gray-100 dark:border-gray-800 shadow-xl overflow-hidden">
                    <div class="bg-gray-50 dark:bg-darkbg p-6 flex flex-col md:flex-row justify-between items-center gap-4 border-b border-gray-100 dark:border-gray-800/50">
                        <div>
                            <p class="text-sm text-gray-500 font-bold mb-1">Order #{{ $order->order_number }}</p>
                            <p class="text-xs text-gray-400">{{ $order->created_at->format('M d, Y h:i A') }}</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="px-4 py-2 rounded-full text-sm font-bold bg-yellow-500/20 text-yellow-500">
                                {{ ucfirst($order->status) }}
                            </span>
                            <span class="text-xl font-black text-primary hidden md:block">Rs. {{ number_format($order->total_amount, 2) }}</span>
                            <a href="{{ route('order.invoice', $order->id) }}" target="_blank" class="bg-gradient-to-r from-gray-800 to-gray-900 hover:from-primary hover:to-secondary text-white px-5 py-2 rounded-xl font-bold text-sm transition-all shadow-md flex items-center gap-2 transform hover:scale-105">
                                <i class="fa-solid fa-file-invoice"></i> Print Bill
                            </a>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <div class="space-y-4">
                            @foreach($order->items as $item)
                                <div class="flex justify-between items-center">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 bg-gray-100 dark:bg-gray-800 rounded-lg flex items-center justify-center">
                                            <i class="fa-solid fa-box text-gray-400"></i>
                                        </div>
                                        <div>
                                            <p class="font-bold text-gray-900 dark:text-white">{{ $item->product->name }}</p>
                                            <p class="text-sm text-gray-500">Qty: {{ $item->quantity }}</p>
                                        </div>
                                    </div>
                                    <p class="font-bold text-gray-900 dark:text-white">Rs. {{ number_format($item->price * $item->quantity, 2) }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white dark:bg-cardbg rounded-2xl border border-gray-100 dark:border-gray-800 shadow-xl p-12 text-center">
            <div class="w-24 h-24 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fa-solid fa-box-open text-4xl text-gray-400"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">No Orders Yet</h2>
            <p class="text-gray-500 mb-8">You haven't placed any orders yet. Start exploring our store!</p>
            <a href="{{ url('/') }}" class="inline-block bg-primary text-white font-bold py-3 px-8 rounded-xl hover:bg-secondary transition-colors">
                Browse Products
            </a>
        </div>
    @endif
</div>
@endsection