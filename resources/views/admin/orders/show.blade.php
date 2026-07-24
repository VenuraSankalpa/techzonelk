@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-8 mt-10 min-h-[70vh]">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-black text-gray-900 dark:text-white">Order Details</h1>
            <p class="text-gray-500 font-bold mt-1">Order #{{ collect(explode('-', $order->order_number))->take(2)->implode('-') }}</p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="bg-gray-500/20 text-gray-500 px-6 py-2 rounded-lg font-bold hover:bg-gray-500 hover:text-white transition">
            <i class="fa-solid fa-arrow-left"></i> Back to Orders
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white dark:bg-cardbg rounded-2xl border border-gray-100 dark:border-gray-800 shadow-xl overflow-hidden p-6">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Items Ordered</h3>
                
                <table class="w-full text-left text-gray-900 dark:text-white">
                    <thead class="border-b border-gray-200 dark:border-gray-700 text-gray-500">
                        <tr>
                            <th class="py-3 px-4 font-bold">Product</th>
                            <th class="py-3 px-4 font-bold text-center">Price</th>
                            <th class="py-3 px-4 font-bold text-center">Quantity</th>
                            <th class="py-3 px-4 font-bold text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr class="border-b border-gray-100 dark:border-gray-800">
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-4">
                                    @if($item->product && $item->product->images->count() > 0)
                                        <img src="{{ Storage::url($item->product->images->where('is_main', true)->first()->image_path ?? $item->product->images->first()->image_path) }}" alt="{{ $item->product->name }}" class="w-16 h-16 object-cover rounded-xl border border-gray-200 dark:border-gray-700">
                                    @else
                                        <div class="w-16 h-16 bg-gray-200 dark:bg-gray-700 rounded-xl border border-gray-200 dark:border-gray-700 flex items-center justify-center text-gray-500">No Img</div>
                                    @endif
                                    <span class="font-bold">{{ $item->product->name ?? 'Unknown Product' }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-4 text-center">Rs {{ number_format($item->price, 2) }}</td>
                            <td class="py-4 px-4 text-center">{{ $item->quantity }}</td>
                            <td class="py-4 px-4 text-right font-bold text-primary">Rs {{ number_format($item->price * $item->quantity, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                
                <div class="mt-6 flex justify-end">
                    <div class="w-1/2">
                        <div class="flex justify-between items-center border-t border-gray-200 dark:border-gray-700 pt-4">
                            <span class="font-bold text-gray-500 text-lg">Total Amount:</span>
                            <span class="font-black text-2xl text-primary">Rs {{ number_format($order->total_amount, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        
        <div class="space-y-6">
            <div class="bg-white dark:bg-cardbg rounded-2xl border border-gray-100 dark:border-gray-800 shadow-xl overflow-hidden p-6">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Customer Details</h3>
                
                <div class="space-y-4 text-gray-700 dark:text-gray-300">
                    <div>
                        <span class="text-gray-500 font-bold block mb-1 text-sm">Name</span>
                        <p class="font-bold text-gray-900 dark:text-white">{{ $order->user->name }}</p>
                    </div>
                    <div>
                        <span class="text-gray-500 font-bold block mb-1 text-sm">Email</span>
                        <p>{{ $order->user->email }}</p>
                    </div>
                    <div>
                        <span class="text-gray-500 font-bold block mb-1 text-sm">Order Date</span>
                        <p>{{ $order->created_at->format('M d, Y h:i A') }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white dark:bg-cardbg rounded-2xl border border-gray-100 dark:border-gray-800 shadow-xl overflow-hidden p-6">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Shipping & Payment</h3>
                
                <div class="space-y-4 text-gray-700 dark:text-gray-300">
                    <div>
                        <span class="text-gray-500 font-bold block mb-1 text-sm">Shipping Address</span>
                        <p class="bg-gray-50 dark:bg-darkbg p-3 rounded-lg">{{ $order->shipping_address }}</p>
                    </div>
                    <div>
                        <span class="text-gray-500 font-bold block mb-1 text-sm">Payment Method</span>
                        <p class="uppercase font-bold text-primary">{{ $order->payment ? $order->payment->payment_method : 'N/A' }}</p>
                    </div>
                    <div>
                        <span class="text-gray-500 font-bold block mb-1 text-sm">Payment Status</span>
                        @if($order->payment && $order->payment->status == 'completed')
                            <span class="bg-green-500/20 text-green-500 px-3 py-1 rounded-full text-xs font-bold">Paid</span>
                        @else
                            <span class="bg-yellow-500/20 text-yellow-500 px-3 py-1 rounded-full text-xs font-bold">Pending</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</div>
@endsection
