@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-8 mt-10 min-h-[70vh]">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-black text-gray-900 dark:text-white">Customer Orders</h1>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-white dark:bg-cardbg rounded-2xl border border-gray-100 dark:border-gray-800 shadow-xl p-6">
            <h3 class="text-gray-500 font-bold mb-2">Weekly Sales (Last 7 Days)</h3>
            <p class="text-3xl font-black text-gray-900 dark:text-white">Rs {{ number_format($weeklySalesTotal, 2) }}</p>
        </div>
        <div class="bg-white dark:bg-cardbg rounded-2xl border border-gray-100 dark:border-gray-800 shadow-xl p-6">
            <h3 class="text-gray-500 font-bold mb-2">Orders This Week</h3>
            <p class="text-3xl font-black text-gray-900 dark:text-white">{{ $weeklySalesCount }} Orders</p>
        </div>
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
                    <th class="py-3 px-4 font-bold">Order Number</th>
                    <th class="py-3 px-4 font-bold">Customer Name</th>
                    <th class="py-3 px-4 font-bold">Total Amount</th>
                    <th class="py-3 px-4 font-bold">Payment Method</th>
                    <th class="py-3 px-4 font-bold">Status</th>
                    <th class="py-3 px-4 font-bold">Date</th>
                    <th class="py-3 px-4 font-bold text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr class="border-b border-gray-100 dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-darkbg/50 transition">
                    <td class="py-4 px-4 font-bold">{{ collect(explode('-', $order->order_number))->take(2)->implode('-') }}</td>
                    <td class="py-4 px-4">{{ $order->user->name }}</td>
                    <td class="py-4 px-4 font-bold text-primary">Rs {{ number_format($order->total_amount, 2) }}</td>
                    <td class="py-4 px-4 uppercase">{{ $order->payment ? $order->payment->payment_method : 'N/A' }}</td>
                    <td class="py-4 px-4">
                        @if($order->status == 'pending')
                            <span class="bg-yellow-500/20 text-yellow-500 px-3 py-1 rounded-full text-xs font-bold">Pending</span>
                        @elseif($order->status == 'completed')
                            <span class="bg-green-500/20 text-green-500 px-3 py-1 rounded-full text-xs font-bold">Completed</span>
                        @else
                            <span class="bg-red-500/20 text-red-500 px-3 py-1 rounded-full text-xs font-bold">{{ ucfirst($order->status) }}</span>
                        @endif
                    </td>
                    <td class="py-4 px-4">{{ $order->created_at->format('M d, Y') }}</td>
                    <td class="py-4 px-4 text-center">
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="bg-blue-500/20 text-blue-500 hover:bg-blue-500 hover:text-white px-3 py-1 rounded-lg transition font-bold text-sm">
                            <i class="fa-solid fa-eye"></i> View
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="mt-4">
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection
