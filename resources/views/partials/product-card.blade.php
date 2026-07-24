
<div class="bg-white dark:bg-cardbg rounded-2xl p-4 border border-gray-100 dark:border-gray-800 hover:border-primary/50 transition-all duration-300 group flex flex-col h-full shadow-md hover:shadow-[0_0_25px_rgba(168,85,247,0.2)] transform hover:-translate-y-1 relative overflow-hidden">
    
    
    @if(isset($isTopSelling) && $isTopSelling)
        <div class="absolute top-3 left-0 bg-gradient-to-r from-red-600 to-rose-500 text-white text-[11px] font-black px-3 py-1 rounded-r-lg uppercase tracking-wider z-20 shadow-[2px_4px_10px_rgba(239,68,68,0.3)] flex items-center gap-1">
            <i class="fa-solid fa-fire text-[10px]"></i>
            Top Selling
        </div>
    @endif
    
    
    <div class="relative bg-gray-50/50 dark:bg-gray-800/30 rounded-xl h-52 flex items-center justify-center mb-5 overflow-hidden group-hover:bg-primary/5 dark:group-hover:bg-primary/10 transition-colors">
        
        
        <button onclick="toggleWishlist(this)" class="absolute top-3 right-3 text-gray-400 hover:text-red-500 z-10 transition-all bg-white/80 dark:bg-black/50 hover:bg-white dark:hover:bg-black w-8 h-8 rounded-full flex items-center justify-center shadow-sm cursor-pointer hover:scale-110">
            <i class="fa-regular fa-heart text-lg pointer-events-none"></i>
        </button>
        
        
        <a href="/product/{{ $id }}?title={{ urlencode($title) }}&price={{ $price }}&category={{ urlencode($category) }}&image={{ urlencode($image) }}&reviews={{ $reviews }}" class="w-full h-full flex items-center justify-center p-4">
            <img src="{{ $image }}" alt="{{ $title }}" class="max-h-full object-contain group-hover:scale-110 transition-transform duration-500 drop-shadow-md">
        </a>
    </div>
    
    
    <div class="flex flex-col flex-grow">
        
        
        <p class="text-[10px] font-bold text-primary dark:text-primary mb-1 uppercase tracking-wider">{{ $category }}</p>
        
        
        <a href="/product/{{ $id }}?title={{ urlencode($title) }}&price={{ $price }}&category={{ urlencode($category) }}&image={{ urlencode($image) }}&reviews={{ $reviews }}">
            <h3 class="font-bold text-base md:text-lg text-gray-900 dark:text-white mb-2 line-clamp-2 hover:text-primary transition-colors leading-tight">{{ $title }}</h3>
        </a>
        
        
        <div class="flex items-center gap-1 text-yellow-400 text-xs mb-4">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star-half-stroke"></i>
            <span class="text-gray-400 dark:text-gray-500 ml-1 font-medium">({{ $reviews }})</span>
        </div>
        
        
        <div class="flex-grow"></div>
        
        
        <div class="font-black text-xl md:text-2xl text-gray-900 dark:text-white mb-4">LKR {{ number_format($price) }}</div>
        
        <!--Add to Cart-->
        <div class="flex flex-col gap-2 mt-auto">
            @if(auth()->check())
                <button onclick="addToCart({{ $id }})" class="w-full bg-gradient-to-r from-primary to-secondary hover:shadow-lg text-white py-2.5 rounded-xl font-bold transition-all text-sm flex items-center justify-center gap-2 transform active:scale-95">
                    <i class="fa-solid fa-cart-shopping"></i> Add to Cart
                </button>
            @else
                <button onclick="window.location.href='{{ route('login') }}'" class="w-full bg-gradient-to-r from-primary to-secondary hover:shadow-lg text-white py-2.5 rounded-xl font-bold transition-all text-sm flex items-center justify-center gap-2 transform active:scale-95">
                    <i class="fa-solid fa-cart-shopping"></i> Add to Cart
                </button>
            @endif
            
            <!--More Details-->
            <a href="/product/{{ $id }}?title={{ urlencode($title) }}&price={{ $price }}&category={{ urlencode($category) }}&image={{ urlencode($image) }}&reviews={{ $reviews }}" class="w-full bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 py-2.5 rounded-xl font-medium transition-colors text-xs flex items-center justify-center gap-2">
                <i class="fa-solid fa-circle-info"></i> More Details
            </a>
        </div>
    </div>
</div>