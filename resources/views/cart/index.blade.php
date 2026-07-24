@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12">
    
    <div class="flex items-center gap-4 mb-8">
        <div class="w-16 h-16 bg-primary/20 rounded-2xl flex items-center justify-center border border-primary/30 shadow-[0_0_20px_rgba(168,85,247,0.3)]">
            <i class="fa-solid fa-cart-shopping text-2xl text-primary"></i>
        </div>
        <div>
            <h1 class="text-3xl md:text-4xl font-black text-gray-900 dark:text-white uppercase tracking-tight">Your Cart</h1>
            <p class="text-gray-500 dark:text-gray-400 font-medium">Review your items before checkout</p>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 dark:bg-green-900/30 border border-green-400 dark:border-green-500/50 text-green-700 dark:text-green-400 px-6 py-4 rounded-2xl mb-8 flex items-center gap-3 shadow-sm">
            <i class="fa-solid fa-circle-check text-xl"></i>
            <span class="font-bold">{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 dark:bg-red-900/30 border border-red-400 dark:border-red-500/50 text-red-700 dark:text-red-400 px-6 py-4 rounded-2xl mb-8 flex items-center gap-3 shadow-sm">
            <i class="fa-solid fa-circle-xmark text-xl"></i>
            <span class="font-bold">{{ session('error') }}</span>
        </div>
    @endif

    @if($cart && $cart->items->count() > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 flex flex-col gap-6">
                @php $totalPrice = 0; @endphp
                
                @foreach($cart->items as $item)
                    @php 
                        $itemTotal = $item->product->price * $item->quantity; //Cart maths
                        $totalPrice += $itemTotal;
                    @endphp
                    
                    <div class="bg-white dark:bg-[#0b0b14] p-4 md:p-6 rounded-[2rem] border border-gray-100 dark:border-gray-800/60 shadow-lg flex flex-col md:flex-row items-center gap-6 group hover:border-primary/40 transition-colors">
                        
                        
                        <div class="w-32 h-32 bg-gray-50 dark:bg-white rounded-2xl flex items-center justify-center p-3 shrink-0">
                            <img src="{{ $item->product->images->count() > 0 ? asset('storage/' . $item->product->images->first()->image_path) : 'https://via.placeholder.com/150?text=No+Image' }}" alt="{{ $item->product->name }}" class="max-h-full object-contain mix-blend-multiply group-hover:scale-110 transition-transform">
                        </div>
                        
                        
                        <div class="flex-1 flex flex-col w-full text-center md:text-left">
                            <span class="text-xs font-bold text-primary uppercase tracking-wider mb-1">{{ $item->product->category->name ?? 'Category' }}</span>
                            <a href="{{ route('product.show', $item->product->id) }}" class="text-xl font-black text-gray-900 dark:text-white hover:text-primary transition-colors leading-tight mb-2">{{ $item->product->name }}</a>
                            <div class="text-gray-500 dark:text-gray-400 text-sm font-medium mb-4">Unit Price: LKR {{ number_format($item->product->price) }}</div>
                            
                            
                            <div class="flex items-center justify-between mt-auto w-full">
                                <div class="bg-gray-100 dark:bg-[#151a20] px-4 py-2 rounded-xl text-gray-900 dark:text-white font-bold border border-gray-200 dark:border-gray-800/50">
                                    Qty: {{ $item->quantity }}
                                </div>
                                
                                 
                                <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-red-500 hover:text-red-600 bg-red-50 dark:bg-red-500/10 hover:bg-red-100 dark:hover:bg-red-500/20 px-4 py-2 rounded-xl text-sm font-bold transition-colors flex items-center gap-2">
                                        <i class="fa-solid fa-trash-can"></i> Remove
                                    </button>
                                </form>
                            </div>
                        </div>
                        
                        
                        <div class="w-full md:w-auto text-center md:text-right md:border-l border-gray-100 dark:border-gray-800/60 md:pl-6">
                            <div class="text-sm text-gray-500 dark:text-gray-400 font-bold mb-1">Total</div>
                            <div class="text-2xl font-black text-gray-900 dark:text-white">LKR {{ number_format($itemTotal) }}</div>
                        </div>
                    </div>
                @endforeach
            </div>

            
            <div class="lg:col-span-1">
                <div class="bg-white dark:bg-[#0b0b14] p-8 rounded-[2rem] border border-gray-100 dark:border-gray-800/60 shadow-xl sticky top-24">
                    <h3 class="text-2xl font-black text-gray-900 dark:text-white mb-6 uppercase">Order Summary</h3>
                    
                    <div class="flex flex-col gap-4 mb-6 text-lg font-medium text-gray-600 dark:text-gray-400">
                        <div class="flex justify-between items-center">
                            <span>Subtotal</span>
                            <span class="text-gray-900 dark:text-white font-bold">LKR {{ number_format($totalPrice) }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span>Shipping</span>
                            <span class="text-green-500 font-bold">Free</span>
                        </div>
                    </div>
                    
                    <hr class="border-gray-200 dark:border-gray-800 mb-6">
                    
                    <div class="flex justify-between items-center mb-8">
                        <span class="text-xl font-bold text-gray-900 dark:text-white">Total</span>
                        <span class="text-3xl font-black text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-pink-500">LKR {{ number_format($totalPrice) }}</span>
                    </div>
                    
                    
                    <a href="{{ route('checkout.index') }}" class="w-full bg-gradient-to-r from-primary to-secondary hover:-translate-y-1 hover:shadow-[0_10px_30px_-10px_rgba(168,85,247,0.5)] text-white h-14 rounded-2xl font-bold text-lg transition-all duration-300 flex items-center justify-center gap-3 uppercase tracking-wider">
                        Proceed to Checkout <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    
                    <div class="mt-6 flex items-center justify-center gap-4 text-gray-400 text-2xl">
                        <i class="fa-brands fa-cc-visa"></i>
                        <i class="fa-brands fa-cc-mastercard"></i>
                        <i class="fa-brands fa-cc-paypal"></i>
                    </div>
                </div>
            </div>
        </div>
    @else
        
        <div class="bg-white dark:bg-[#0b0b14] border border-gray-100 dark:border-gray-800/60 rounded-[2rem] p-12 lg:p-24 shadow-xl flex flex-col items-center justify-center text-center">
            <div class="w-32 h-32 bg-gray-50 dark:bg-[#151a20] rounded-full flex items-center justify-center border-4 border-dashed border-gray-200 dark:border-gray-800 mb-8">
                <i class="fa-solid fa-cart-arrow-down text-5xl text-gray-300 dark:text-gray-700"></i>
            </div>
            <h2 class="text-3xl md:text-4xl font-black text-gray-900 dark:text-white mb-4">Your cart is empty</h2>
            <p class="text-gray-500 dark:text-gray-400 text-lg mb-10 max-w-md">Looks like you haven't added anything to your cart yet. Discover our amazing products!</p>
            <a href="{{ url('/products/all') }}" class="bg-gradient-to-r from-primary to-secondary hover:shadow-[0_10px_30px_-10px_rgba(168,85,247,0.5)] text-white px-8 py-4 rounded-2xl font-bold text-lg transition-all duration-300 flex items-center gap-3 hover:-translate-y-1">
                <i class="fa-solid fa-store"></i> Start Shopping
            </a>
        </div>
    @endif
</div>
@endsection
