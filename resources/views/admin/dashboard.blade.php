@extends('layouts.admin')

@section('content')
<div class="space-y-8">
    
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-[#151a20] p-6 rounded-2xl border border-gray-800 border-l-4 border-l-blue-500">
            <p class="text-gray-400 text-sm font-medium mb-1">Total Products</p>
            <h3 class="text-3xl font-black text-white">{{ $totalProducts ?? 0 }}</h3>
        </div>
        
        <div class="bg-[#151a20] p-6 rounded-2xl border border-gray-800 border-l-4 border-l-purple-500">
            <p class="text-gray-400 text-sm font-medium mb-1">Today's Sales</p>
            <h3 class="text-3xl font-black text-white">Rs {{ number_format($todaySales ?? 0) }}</h3>
        </div>
        
        <div class="bg-[#151a20] p-6 rounded-2xl border border-gray-800 border-l-4 border-l-pink-500">
            <p class="text-gray-400 text-sm font-medium mb-1">This Week Sales</p>
            <h3 class="text-3xl font-black text-white">Rs {{ number_format($weeklySales ?? 0) }}</h3>
        </div>
        
        <div class="bg-[#151a20] p-6 rounded-2xl border border-gray-800 border-l-4 border-l-green-500">
            <p class="text-gray-400 text-sm font-medium mb-1">This Month Sales</p>
            <h3 class="text-3xl font-black text-white">Rs {{ number_format($monthlySales ?? 0) }}</h3>
        </div>
    </div>

    
    <div class="bg-[#151a20] rounded-2xl border border-gray-800 overflow-hidden">
        <div class="p-6 border-b border-gray-800 flex justify-between items-center">
            <h3 class="text-xl font-bold text-white">Recent Orders</h3>
            <a href="{{ route('admin.orders.index') }}" class="text-purple-500 hover:text-purple-400 font-medium text-sm">View All</a>
        </div>
        
        <table class="w-full text-left text-sm">
            <thead class="text-gray-400 bg-[#0b0b14]/50">
                <tr>
                    <th class="py-4 px-6 font-medium">Order ID</th>
                    <th class="py-4 px-6 font-medium">Customer</th>
                    <th class="py-4 px-6 font-medium">Date</th>
                    <th class="py-4 px-6 font-medium">Amount</th>
                    <th class="py-4 px-6 font-medium">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800">
                @if(isset($recentOrders) && $recentOrders->count() > 0)
                    @foreach($recentOrders as $order)
                    <tr class="hover:bg-gray-800/30 transition">
                        <td class="py-4 px-6 text-white font-medium">#{{ collect(explode('-', $order->order_number))->take(2)->implode('-') }}</td>
                        <td class="py-4 px-6">{{ $order->user->name }}</td>
                        <td class="py-4 px-6">{{ $order->created_at->format('M d, Y') }}</td>
                        <td class="py-4 px-6 text-white font-medium">Rs {{ number_format($order->total_amount, 2) }}</td>
                        <td class="py-4 px-6">
                            @if($order->status == 'pending')
                                <span class="bg-yellow-500/20 text-yellow-500 px-3 py-1 rounded-full text-xs font-bold">Pending</span>
                            @elseif($order->status == 'completed')
                                <span class="bg-green-500/20 text-green-500 px-3 py-1 rounded-full text-xs font-bold">Completed</span>
                            @else
                                <span class="bg-red-500/20 text-red-500 px-3 py-1 rounded-full text-xs font-bold">{{ ucfirst($order->status) }}</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="5" class="py-8 text-center text-gray-500">No orders yet.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

</div>
@endsection
