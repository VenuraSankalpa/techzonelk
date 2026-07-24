@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12">
    
    
    <nav class="text-sm text-gray-500 mb-8 font-medium">
        <a href="/" class="hover:text-primary transition">Home</a> 
        <i class="fa-solid fa-chevron-right text-[10px] mx-3 opacity-50"></i>
        <a href="/products/{{ strtolower($product->category->name ?? 'all') }}" class="hover:text-primary transition">Products</a> 
        <i class="fa-solid fa-chevron-right text-[10px] mx-3 opacity-50"></i>
        <span class="text-gray-900 dark:text-white">{{ $product->name }}</span>
    </nav>

    
    <div class="bg-white dark:bg-[#0b0b14] border border-gray-100 dark:border-gray-800/60 rounded-[2rem] p-6 lg:p-12 shadow-2xl transition-colors">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16">
            
            
            <div class="lg:col-span-7 flex flex-col">
                
                
                <div class="flex-1 flex flex-col">
                    
                    <div id="imageZoomContainer" onmousemove="zoomImage(event)" onmouseleave="resetZoom()" class="bg-gray-50 dark:bg-white rounded-3xl h-[400px] md:h-[500px] flex items-center justify-center p-8 relative group overflow-hidden border border-gray-100 dark:border-gray-800 shadow-inner cursor-zoom-in">
                        
                        
                        <div class="absolute inset-0 bg-gradient-to-br from-purple-600/20 to-pink-500/20 opacity-80 transform -skew-x-12 scale-150 origin-top-left -translate-y-20 -translate-x-20 transition-transform duration-700"></div>
                        
                        
                        <button class="absolute top-5 right-5 text-gray-400 hover:text-red-500 bg-white/80 backdrop-blur-md w-12 h-12 rounded-full shadow-lg transition-colors z-20 flex items-center justify-center">
                            <i class="fa-regular fa-heart text-xl"></i>
                        </button>

                        
                        <div class="absolute bottom-5 right-5 text-gray-500 bg-white/80 backdrop-blur-md w-10 h-10 rounded-full shadow-md z-20 flex items-center justify-center pointer-events-none opacity-70 group-hover:opacity-0 transition-opacity">
                            <i class="fa-solid fa-magnifying-glass-plus"></i>
                        </div>
                        
                        
                        <img id="mainProductImage" src="{{ $product->images->count() > 0 ? asset('storage/' . $product->images->first()->image_path) : 'https://via.placeholder.com/600?text=No+Image' }}" alt="{{ $product->name }}" class="relative z-10 max-h-full object-contain drop-shadow-2xl transition-transform duration-200 mix-blend-multiply">
                    </div>
                    
                    
                    <div class="flex gap-4 mt-6 overflow-x-auto justify-center pb-2">
                        @if($product->images && $product->images->count() > 0)
                            @foreach($product->images as $index => $image)
                                <div onclick="changeMainImage(this)" class="thumbnail-btn bg-white rounded-2xl w-16 h-16 md:w-20 md:h-20 flex items-center justify-center p-2 border{{ $index == 0 ? '-2 border-primary opacity-100' : ' border-gray-200 dark:border-gray-800 opacity-60 hover:opacity-100' }} cursor-pointer transition-all shrink-0">
                                    <img src="{{ asset('storage/' . $image->image_path) }}" class="max-h-full object-contain mix-blend-multiply">
                                </div>
                            @endforeach
                        @else
                            <div class="thumbnail-btn bg-white rounded-2xl w-16 h-16 md:w-20 md:h-20 flex items-center justify-center p-2 border-2 border-primary cursor-pointer transition-all shrink-0">
                                <img src="https://via.placeholder.com/150?text=No+Image" class="max-h-full object-contain mix-blend-multiply">
                            </div>
                        @endif
                    </div>
                    
                    
                    <div class="mt-6 flex justify-center">
                        <div class="bg-gradient-to-r from-yellow-400 to-yellow-600 text-white font-black text-xs uppercase tracking-widest px-6 py-3 rounded-full shadow-[0_10px_20px_-10px_rgba(234,179,8,0.5)] z-20 flex items-center gap-3 border border-yellow-300/50 hover:scale-105 transition-transform cursor-pointer">
                            <i class="fa-solid fa-award text-lg"></i> 1 Year TechZone Warranty
                        </div>
                    </div>
                </div>
            </div>
            
            <script>
                function zoomImage(e) {
                    const container = document.getElementById('imageZoomContainer');
                    const img = document.getElementById('mainProductImage');
                    const rect = container.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    const xPercent = (x / rect.width) * 100;
                    const yPercent = (y / rect.height) * 100;
                    img.style.transformOrigin = `${xPercent}% ${yPercent}%`;
                    img.style.transform = 'scale(2.5)';
                }

                function resetZoom() {
                    const img = document.getElementById('mainProductImage');
                    img.style.transformOrigin = 'center center';
                    img.style.transform = 'scale(1)';
                }

                function changeMainImage(element) {
                    const newImageSrc = element.querySelector('img').src;
                    document.getElementById('mainProductImage').src = newImageSrc;
                    document.querySelectorAll('.thumbnail-btn').forEach(btn => {
                        btn.classList.remove('border-2', 'border-primary', 'opacity-100');
                        btn.classList.add('border', 'border-gray-200', 'dark:border-gray-800', 'opacity-60');
                    });
                    element.classList.remove('border', 'border-gray-200', 'dark:border-gray-800', 'opacity-60');
                    element.classList.add('border-2', 'border-primary', 'opacity-100');
                }

                function incrementQty() {
                    let qty = document.getElementById('qtyValue');
                    let currentVal = parseInt(qty.innerText);
                    let maxStock = {{ $product->stock }};
                    if (currentVal < maxStock) {
                        qty.innerText = currentVal + 1;
                    }
                }

                function decrementQty() {
                    let qty = document.getElementById('qtyValue');
                    let currentVal = parseInt(qty.innerText);
                    if (currentVal > 1) {
                        qty.innerText = currentVal - 1;
                    }
                }
            </script>
            
            
            <div class="lg:col-span-5 flex flex-col justify-center">
                
                <p class="text-gray-500 dark:text-gray-400 text-sm font-medium mb-2">{{ $product->brand ?? 'TechZone LK' }}</p>
                
                <h1 class="text-4xl lg:text-6xl font-black text-gray-900 dark:text-white mb-6 leading-[1.1] uppercase tracking-tight">{{ $product->name }}</h1>
                
                
                <div class="flex flex-wrap items-center gap-4 mb-8">
                    <span class="bg-primary/10 text-primary dark:bg-primary/20 dark:text-purple-300 text-xs font-bold px-4 py-1.5 rounded-full uppercase tracking-wide border border-primary/20">{{ $product->category->name ?? 'Category' }}</span>
                    <div class="w-1.5 h-1.5 bg-gray-300 dark:bg-gray-700 rounded-full"></div>
                    <div class="flex items-center gap-1 text-yellow-400 text-sm">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= round($averageRating))
                                <i class="fa-solid fa-star"></i>
                            @else
                                <i class="fa-regular fa-star"></i>
                            @endif
                        @endfor
                    </div>
                    <span class="text-gray-500 dark:text-gray-400 text-sm font-medium">({{ $product->reviews->count() }} Reviews)</span>
                    <div class="w-1.5 h-1.5 bg-gray-300 dark:bg-gray-700 rounded-full"></div>
                    @if($product->stock > 0)
                        <span class="text-green-500 text-sm font-bold flex items-center gap-1.5"><i class="fa-solid fa-circle-check"></i>In Stock ({{ $product->stock }} left)</span>
                    @else
                        <span class="text-red-500 text-sm font-bold flex items-center gap-1.5"><i class="fa-solid fa-circle-xmark"></i>Out of Stock</span>
                    @endif
                </div>
                
                
                <div class="text-4xl lg:text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-pink-500 mb-8">
                    LKR {{ number_format($product->price) }}
                </div>
                
                
                <p class="text-gray-600 dark:text-gray-400 mb-8 leading-relaxed text-lg">
                    {{ $product->description ?: 'Dominate the digital battlefield with our premium selection. Engineered for serious performance and real-world durability, this powerhouse features lightning-fast processing and advanced graphics.' }}
                </p>
                
                <hr class="border-gray-100 dark:border-gray-800/60 mb-8">
                
                
                <div class="flex items-center gap-4">
                    
                    <div class="flex items-center bg-gray-50 dark:bg-[#151a20] rounded-2xl h-14 border border-gray-200 dark:border-gray-800/50">
                        <button onclick="decrementQty()" class="px-5 text-gray-500 hover:text-primary transition-colors text-lg"><i class="fa-solid fa-minus"></i></button>
                        <span id="qtyValue" class="w-10 text-center font-bold text-lg text-gray-900 dark:text-white">1</span>
                        <button onclick="incrementQty()" class="px-5 text-gray-500 hover:text-primary transition-colors text-lg"><i class="fa-solid fa-plus"></i></button>
                    </div>
                    
                    
                    @if(auth()->check())
                        <button onclick="addToCart({{ $product->id }})" class="flex-1 {{ $product->stock > 0 ? 'bg-gradient-to-r from-primary to-secondary hover:-translate-y-1 hover:shadow-[0_10px_30px_-10px_rgba(168,85,247,0.5)]' : 'bg-gray-400 cursor-not-allowed' }} text-white h-14 rounded-2xl font-bold text-lg transition-all duration-300 flex items-center justify-center gap-3" {{ $product->stock == 0 ? 'disabled' : '' }}>
                            <i class="fa-solid fa-cart-shopping"></i> Add to Cart
                        </button>
                    @else
                        <button onclick="window.location.href='{{ route('login') }}'" class="flex-1 {{ $product->stock > 0 ? 'bg-gradient-to-r from-primary to-secondary hover:-translate-y-1 hover:shadow-[0_10px_30px_-10px_rgba(168,85,247,0.5)]' : 'bg-gray-400 cursor-not-allowed' }} text-white h-14 rounded-2xl font-bold text-lg transition-all duration-300 flex items-center justify-center gap-3" {{ $product->stock == 0 ? 'disabled' : '' }}>
                            <i class="fa-solid fa-cart-shopping"></i> Add to Cart
                        </button>
                    @endif
                </div>
                
            </div>
        </div>
    </div>

    
    <div class="mt-8 bg-white dark:bg-[#0b0b14] border border-gray-100 dark:border-gray-800/60 rounded-[2rem] p-6 lg:p-12 shadow-xl mb-12">
        <h2 class="text-3xl font-black text-gray-900 dark:text-white mb-8">Technical Specifications</h2>
        
        <div class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-800/60">
            <table class="w-full text-left text-sm lg:text-base border-collapse">
                <tbody class="text-gray-700 dark:text-gray-300">
                    @php
                        $specs = is_string($product->specifications) ? json_decode($product->specifications, true) : $product->specifications;
                    @endphp
                    
                    @if(!empty($specs) && is_array($specs))
                        @foreach($specs as $key => $value)
                            <tr class="border-b border-gray-200 dark:border-gray-800/60 hover:bg-gray-50 dark:hover:bg-[#151a20] transition-colors">
                                <td class="py-4 px-6 font-bold text-gray-900 dark:text-gray-100 w-1/3 bg-gray-50/80 dark:bg-[#11161d]/80 border-r border-gray-200 dark:border-gray-800/60">{{ $key }}</td>
                                <td class="py-4 px-6">{{ $value }}</td>
                            </tr>
                        @endforeach
                    @else
                        @if(!empty($product->specifications))
                            <tr class="border-b border-gray-200 dark:border-gray-800/60 hover:bg-gray-50 dark:hover:bg-[#151a20] transition-colors">
                                <td colspan="2" class="py-4 px-6 leading-relaxed">{{ $product->specifications }}</td>
                            </tr>
                        @else
                            <tr class="border-b border-gray-200 dark:border-gray-800/60 hover:bg-gray-50 dark:hover:bg-[#151a20] transition-colors">
                                <td class="py-4 px-6 font-bold text-gray-900 dark:text-gray-100 w-1/3 bg-gray-50/80 dark:bg-[#11161d]/80 border-r border-gray-200 dark:border-gray-800/60">Information</td>
                                <td class="py-4 px-6">No specific technical specifications provided for this product.</td>
                            </tr>
                        @endif
                    @endif
                    <tr class="hover:bg-gray-50 dark:hover:bg-[#151a20] transition-colors">
                        <td class="py-4 px-6 font-bold text-gray-900 dark:text-gray-100 bg-gray-50/80 dark:bg-[#11161d]/80 border-r border-gray-200 dark:border-gray-800/60">Warranty & Support</td>
                        <td class="py-4 px-6">1 Year Comprehensive TechZone Warranty</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    
    <div class="mt-16 bg-white dark:bg-[#0b0b14] border border-gray-100 dark:border-gray-800/60 rounded-[2rem] p-6 lg:p-12 shadow-xl mb-12">
        <h2 class="text-3xl font-black text-gray-900 dark:text-white mb-8">Customer Reviews</h2>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <div class="lg:col-span-1 bg-gray-50 dark:bg-[#151a20] p-8 rounded-3xl border border-gray-200 dark:border-gray-800 h-max">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Write a Review</h3>
                
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif
                
                <form action="{{ route('product.review.store', $product->id) }}" method="POST" class="space-y-4" 
                      @if(!auth()->check()) onsubmit="event.preventDefault(); window.location.href='{{ route('login') }}';" @endif>
                    @csrf
                    <div>
                        <label class="block text-sm font-bold text-gray-500 mb-2">Rating (1-5)</label>
                        <select name="rating" class="w-full bg-white dark:bg-[#1a1f26] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-primary transition-colors" required>
                            <option value="5">5 - Excellent</option>
                            <option value="4">4 - Good</option>
                            <option value="3">3 - Average</option>
                            <option value="2">2 - Poor</option>
                            <option value="1">1 - Terrible</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-500 mb-2">Your Review</label>
                        <textarea name="comment" rows="4" class="w-full bg-white dark:bg-[#1a1f26] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-primary transition-colors" placeholder="What do you think about this product?" required></textarea>
                    </div>
                    <button type="submit" class="bg-primary hover:bg-secondary text-white font-bold py-3.5 rounded-xl transition-colors mt-2 shadow-lg shadow-primary/30">Submit Review</button>
                </form>
            </div>

            <div class="lg:col-span-2 flex flex-col gap-6">
                @forelse($product->reviews as $review)
                    <div class="bg-gray-50 dark:bg-[#151a20] p-6 rounded-2xl border border-gray-200 dark:border-gray-800 hover:border-primary/50 transition-colors">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-gradient-to-tr from-primary to-purple-500 rounded-full flex items-center justify-center text-white font-bold text-lg shadow-md">{{ strtoupper(substr($review->user->name ?? 'U', 0, 1)) }}</div>
                                <div>
                                    <h4 class="text-gray-900 dark:text-white font-bold">{{ $review->user->name ?? 'User' }}</h4>
                                    <span class="text-xs text-gray-500 font-medium">{{ $review->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                            <div class="text-yellow-400 text-sm">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $review->rating)
                                        <i class="fa-solid fa-star"></i>
                                    @else
                                        <i class="fa-regular fa-star text-gray-400"></i>
                                    @endif
                                @endfor
                            </div>
                        </div>
                        <p class="text-gray-600 dark:text-gray-400 leading-relaxed text-sm">{{ $review->comment }}</p>
                    </div>
                @empty
                    <div class="bg-gray-50 dark:bg-[#151a20] p-10 rounded-2xl border border-gray-200 dark:border-gray-800 flex flex-col items-center justify-center text-center">
                        <i class="fa-regular fa-comments text-5xl text-gray-300 dark:text-gray-700 mb-4"></i>
                        <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-2">No Reviews Yet</h4>
                        <p class="text-gray-500 dark:text-gray-400">Be the first to review this product!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
