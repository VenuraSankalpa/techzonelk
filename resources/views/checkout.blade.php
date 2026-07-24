@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 mt-10 min-h-[70vh]">
    <h1 class="text-3xl font-black mb-8 text-gray-900 dark:text-white">Checkout</h1>

    <div class="flex flex-col lg:flex-row gap-8">
        
        <div class="lg:w-2/3">
            <div class="bg-white dark:bg-cardbg rounded-2xl border border-gray-100 dark:border-gray-800 shadow-xl p-8">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Delivery Details</h2>
                
                <form action="{{ route('checkout.place') }}" method="POST" id="checkoutForm">
                    @csrf
                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 dark:text-gray-400 mb-2">Delivery Address</label>
                            
                            <textarea name="address" required rows="3" class="w-full bg-gray-50 dark:bg-darkbg border border-gray-200 dark:border-gray-700 rounded-xl p-3 text-gray-900 dark:text-white focus:border-primary focus:outline-none">{{ auth()->user()->address }}</textarea>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 dark:text-gray-400 mb-2">Phone Number</label>
                            <input type="text" name="phone" required value="{{ auth()->user()->phone }}" class="w-full bg-gray-50 dark:bg-darkbg border border-gray-200 dark:border-gray-700 rounded-xl p-3 text-gray-900 dark:text-white focus:border-primary focus:outline-none">
                        </div>

                        <h2 class="text-xl font-bold text-gray-900 dark:text-white mt-8 mb-4">Payment Method</h2>
                        <div class="grid grid-cols-2 gap-4">
                            <label class="relative flex cursor-pointer rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-darkbg p-4 hover:border-primary focus-within:ring-2 focus-within:ring-primary">
                                <input type="radio" name="payment_method" value="cash" checked class="sr-only">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-green-500/20 text-green-500 rounded-full flex items-center justify-center">
                                        <i class="fa-solid fa-money-bill-wave"></i>
                                    </div>
                                    <span class="font-bold text-gray-900 dark:text-white">Cash on Delivery</span>
                                </div>
                            </label>

                            <label class="relative flex cursor-pointer rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-darkbg p-4 opacity-50">
                                <input type="radio" name="payment_method" value="card" disabled class="sr-only">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-blue-500/20 text-blue-500 rounded-full flex items-center justify-center">
                                        <i class="fa-solid fa-credit-card"></i>
                                    </div>
                                    <span class="font-bold text-gray-900 dark:text-white">Card (Coming Soon)</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        
        <div class="lg:w-1/3">
            <div class="bg-white dark:bg-cardbg rounded-2xl border border-gray-100 dark:border-gray-800 shadow-xl p-6 sticky top-24">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Your Order</h2>
                
                <div class="space-y-4 mb-6 max-h-60 overflow-y-auto pr-2"> 
                    @php $total = 0; @endphp
                    @foreach($cart->items as $item)
                        @php $total += $item->product->price * $item->quantity; @endphp
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-600 dark:text-gray-400">{{ $item->product->name }} <span class="text-primary font-bold">x{{ $item->quantity }}</span></span>
                            <span class="font-bold text-gray-900 dark:text-white">Rs. {{ number_format($item->product->price * $item->quantity, 2) }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="h-px w-full bg-gray-200 dark:bg-gray-700 my-4"></div>
                
                <div class="space-y-2 text-gray-600 dark:text-gray-400 mb-6">
                    <div class="flex justify-between text-lg mt-4">
                        <span class="font-black text-gray-900 dark:text-white">Total to Pay</span>
                        <span class="font-black text-primary text-xl">Rs. {{ number_format($total, 2) }}</span>
                    </div>
                </div>

                <!--button-->
                <button type="button" onclick="document.getElementById('checkoutForm').submit()" class="w-full bg-gradient-to-r from-primary to-secondary text-white font-bold py-4 rounded-xl hover:-translate-y-1 transition-transform shadow-lg shadow-purple-500/30">
                    Place Order Now
                </button>
            </div>
        </div>
    </div>
</div>
@endsection