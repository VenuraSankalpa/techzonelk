@extends('layouts.app')

@section('content')


<section class="relative w-full h-[60vh] md:h-[80vh] bg-black overflow-hidden">
    <div class="swiper heroSwiper w-full h-full">
        <div class="swiper-wrapper">
            
            
            <div class="swiper-slide relative w-full h-full flex items-center">
                <img src="https://images.unsplash.com/photo-1587202372634-32705e3bf49c?q=80&w=1920&auto=format&fit=crop" alt="Hero 1" class="absolute inset-0 w-full h-full object-cover opacity-60">
                <div class="absolute inset-0 bg-gradient-to-r from-black/90 via-black/60 to-black/10"></div>
                
                <div class="relative z-10 container mx-auto px-6 md:px-12 text-left" data-aos="fade-up">
                    <span class="inline-block py-1 px-3 bg-primary text-white text-xs font-bold tracking-widest uppercase rounded-sm mb-4">New Arrival</span>
                    <h1 class="text-4xl md:text-7xl font-black text-white mb-4 leading-tight">
                        BEST LATEST <br> <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-primary">SMARTPHONES</span>
                    </h1>
                    <p class="text-gray-200 max-w-lg mb-8 text-sm md:text-lg font-medium">Find the perfect phone for your daily use, photography, or entertainment at the best prices.</p>
                    <a href="/products/all" class="bg-primary hover:bg-secondary text-white px-8 py-3 rounded-lg font-bold transition shadow-[0_0_20px_rgba(168,85,247,0.5)]">Shop Now</a>
                </div>
            </div>

            
            <div class="swiper-slide relative w-full h-full flex items-center">
                <img src="https://images.unsplash.com/photo-1593640408182-31c70c8268f5?q=80&w=1920&auto=format&fit=crop" alt="Hero 2" class="absolute inset-0 w-full h-full object-cover opacity-60">
                <div class="absolute inset-0 bg-gradient-to-r from-black/90 via-black/60 to-black/10"></div>
                <div class="relative z-10 container mx-auto px-6 md:px-12 text-left">
                    <span class="inline-block py-1 px-3 bg-blue-500 text-white text-xs font-bold tracking-widest uppercase rounded-sm mb-4">Top Rated</span>
                    <h1 class="text-4xl md:text-7xl font-black text-white mb-4 leading-tight">
                        LAPTOPS FOR <br> <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-blue-600">EVERYONE</span>
                    </h1>
                    <p class="text-gray-200 max-w-lg mb-8 text-sm md:text-lg font-medium">Whether for office work, university studies, or watching movies, we have the best laptops for you.</p>
                    <a href="/products/all" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-bold transition shadow-[0_0_20px_rgba(37,99,235,0.5)]">View Laptops</a>
                </div>
            </div>

            
            <div class="swiper-slide relative w-full h-full flex items-center">
                <img src="https://images.unsplash.com/photo-1591488320449-011701bb6704?q=80&w=1920&auto=format&fit=crop" alt="Hero 3" class="absolute inset-0 w-full h-full object-cover opacity-60">
                <div class="absolute inset-0 bg-gradient-to-r from-black/90 via-black/60 to-black/10"></div>
                <div class="relative z-10 container mx-auto px-6 md:px-12 text-left">
                    <span class="inline-block py-1 px-3 bg-orange-500 text-white text-xs font-bold tracking-widest uppercase rounded-sm mb-4">Quality Deals</span>
                    <h1 class="text-4xl md:text-7xl font-black text-white mb-4 leading-tight">
                        TRUSTED <br> <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-400 to-orange-600">ELECTRONICS</span>
                    </h1>
                    <p class="text-gray-200 max-w-lg mb-8 text-sm md:text-lg font-medium">Buy guaranteed electronic devices and accessories with confidence and peace of mind.</p>
                    <a href="/products/all" class="bg-orange-600 hover:bg-orange-700 text-white px-8 py-3 rounded-lg font-bold transition shadow-[0_0_20px_rgba(234,88,12,0.5)]">Explore Now</a>
                </div>
            </div>

            
            <div class="swiper-slide relative w-full h-full flex items-center">
                <img src="https://images.unsplash.com/photo-1542751371-adc38448a05e?q=80&w=1920&auto=format&fit=crop" alt="Hero 4" class="absolute inset-0 w-full h-full object-cover opacity-60">
                <div class="absolute inset-0 bg-gradient-to-r from-black/90 via-black/60 to-black/10"></div>
                <div class="relative z-10 container mx-auto px-6 md:px-12 text-left">
                    <span class="inline-block py-1 px-3 bg-pink-500 text-white text-xs font-bold tracking-widest uppercase rounded-sm mb-4">Accessories</span>
                    <h1 class="text-4xl md:text-7xl font-black text-white mb-4 leading-tight">
                        ESSENTIAL <br> <span class="text-transparent bg-clip-text bg-gradient-to-r from-pink-400 to-pink-600">ACCESSORIES</span>
                    </h1>
                    <p class="text-gray-200 max-w-lg mb-8 text-sm md:text-lg font-medium">Get chargers, headphones, covers, and more to complete your daily electronic needs.</p>
                    <a href="/products/all" class="bg-pink-600 hover:bg-pink-700 text-white px-8 py-3 rounded-lg font-bold transition shadow-[0_0_20px_rgba(236,72,153,0.5)]">Shop Accessories</a>
                </div>
            </div>

        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next text-white hidden md:flex"></div>
        <div class="swiper-button-prev text-white hidden md:flex"></div>
    </div>
</section>


<section class="container mx-auto px-4 -mt-8 relative z-20" data-aos="fade-up">
    <div class="bg-white dark:bg-cardbg rounded-2xl border border-gray-200 dark:border-gray-800 p-6 flex flex-wrap lg:flex-nowrap justify-between gap-6 shadow-xl transition-colors">
        <div class="flex items-center gap-4">
            <i class="fa-solid fa-shield-halved text-2xl text-primary"></i>
            <div><h4 class="text-gray-900 dark:text-white font-bold text-sm">Secure Shopping</h4><p class="text-xs text-gray-500">100% secure payment</p></div>
        </div>
        <div class="hidden lg:block w-px bg-gray-200 dark:bg-gray-700"></div>
        <div class="flex items-center gap-4">
            <i class="fa-solid fa-truck-fast text-2xl text-primary"></i>
            <div><h4 class="text-gray-900 dark:text-white font-bold text-sm">Free Delivery</h4><p class="text-xs text-gray-500">Islandwide delivery</p></div>
        </div>
        <div class="hidden lg:block w-px bg-gray-200 dark:bg-gray-700"></div>
        <div class="flex items-center gap-4">
            <i class="fa-solid fa-award text-2xl text-primary"></i>
            <div><h4 class="text-gray-900 dark:text-white font-bold text-sm">1 Year Warranty</h4><p class="text-xs text-gray-500">Warranty on products</p></div>
        </div>
        <div class="hidden lg:block w-px bg-gray-200 dark:bg-gray-700"></div>
        <div class="flex items-center gap-4">
            <i class="fa-solid fa-headset text-2xl text-primary"></i>
            <div><h4 class="text-gray-900 dark:text-white font-bold text-sm">24/7 Support</h4><p class="text-xs text-gray-500">Customer support</p></div>
        </div>
    </div>
</section>


<section class="container mx-auto px-4 py-8" data-aos="fade-up">
    <div class="swiper categorySwiper rounded-3xl overflow-hidden border border-gray-200 dark:border-gray-800 shadow-xl">
        <div class="swiper-wrapper">
            
            
            <div class="swiper-slide relative h-64 bg-gray-900 group cursor-pointer overflow-hidden">
               <img src="https://images.unsplash.com/photo-1616348436168-de43ad0db179?q=80&w=800"
                    alt="Smartphones" class="absolute inset-0 w-full h-full object-cover opacity-50 group-hover:opacity-70 group-hover:scale-110 transition duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent"></div>
                <div class="relative z-10 flex flex-col justify-end h-full p-6">
                    <h2 class="text-2xl font-bold text-white tracking-wider uppercase">Phones</h2>
                </div>
            </div>
            
            <div class="swiper-slide relative h-64 bg-gray-900 group cursor-pointer overflow-hidden">
                <img src="https://images.unsplash.com/photo-1603302576837-37561b2e2302?q=80&w=800" 
                     alt="Gaming Laptops" class="absolute inset-0 w-full h-full object-cover opacity-50 group-hover:opacity-70 group-hover:scale-110 transition duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent"></div>
                <div class="relative z-10 flex flex-col justify-end h-full p-6">
                    <h2 class="text-2xl font-bold text-white tracking-wider uppercase">Laptops</h2>
                </div>
            </div>

            
            <div class="swiper-slide relative h-64 bg-gray-900 group cursor-pointer overflow-hidden">
                <img src="https://images.unsplash.com/photo-1587202372775-e229f172b9d7?q=80&w=800" 
                     alt="Gaming PCs" class="absolute inset-0 w-full h-full object-cover opacity-50 group-hover:opacity-70 group-hover:scale-110 transition duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent"></div>
                <div class="relative z-10 flex flex-col justify-end h-full p-6">
                    <h2 class="text-2xl font-bold text-white tracking-wider uppercase">Gaming PCs</h2>
                </div>
            </div>

            
            <div class="swiper-slide relative h-64 bg-gray-900 group cursor-pointer overflow-hidden">
                <img src="https://images.unsplash.com/photo-1591488320449-011701bb6704?q=80&w=800" 
                     alt="Components" class="absolute inset-0 w-full h-full object-cover opacity-50 group-hover:opacity-70 group-hover:scale-110 transition duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent"></div>
                <div class="relative z-10 flex flex-col justify-end h-full p-6">
                    <h2 class="text-2xl font-bold text-white tracking-wider uppercase">Components</h2>
                </div>
            </div>

            
           <div class="swiper-slide relative h-64 bg-gray-900 group cursor-pointer overflow-hidden">
                <img src="https://images.unsplash.com/photo-1552820728-8b83bb6b773f?q=80&w=800" 
                     alt="Accessories" class="absolute inset-0 w-full h-full object-cover opacity-50 group-hover:opacity-70 group-hover:scale-110 transition duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent"></div>
                <div class="relative z-10 flex flex-col justify-end h-full p-6">
                    <h2 class="text-2xl font-bold text-white tracking-wider uppercase">Accessories</h2>
                </div>
            </div>

        </div>
    </div>
</section>


<section class="container mx-auto px-4 py-16">
    <div class="flex flex-col lg:flex-row items-center gap-12">
        
        <div class="w-full lg:w-1/3" data-aos="fade-right">
            <h2 class="text-3xl md:text-5xl font-black text-gray-900 dark:text-white mb-6 leading-tight">
                EXPERIENCE <br>THE NEXT <span class="text-primary">LEVEL</span>
            </h2>
            <p class="text-gray-600 dark:text-gray-400 mb-8 leading-relaxed">
                We bring you the absolute best hardware in the market. Watch our latest setup builds, product reviews, and unboxings directly from our tech studio. 
            </p>
            <a href="{{ url('/about') }}" class="inline-flex items-center gap-2 border-2 border-primary text-primary hover:bg-primary hover:text-white font-bold px-6 py-3 rounded-lg transition-all">
                about us <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
        
        <div class="w-full lg:w-2/3 relative rounded-3xl overflow-hidden shadow-2xl border border-gray-200 dark:border-gray-800" data-aos="fade-left">
            <div class="aspect-w-16 aspect-h-9 relative bg-black">
                <video autoplay loop muted playsinline class="w-full h-full object-cover">
                    <source src="{{ asset('video/clideo_editor_b3f64de7fbe04612a98d659e3210fd32.mp4') }}" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>
        </div>
    </div>
</section>


<section class="container mx-auto px-4 pt-3 pb-15 mb-12">
    <div class="flex justify-between items-end mb-10" data-aos="fade-up">
        <div>
            <h2 class="text-3xl font-black text-gray-900 dark:text-white">Top Selling Products</h2>
            <p class="text-gray-500 mt-2">Discover our most demanded gear and components.</p>
        </div>
    </div>

    
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($topSellingProducts as $product)
            @php
                $mainImage = $product->images->where('is_main', true)->first();
                $imagePath = $mainImage ? asset('storage/' . $mainImage->image_path) : ($product->images->first() ? asset('storage/' . $product->images->first()->image_path) : asset('assets/images/placeholder.jpg'));
                // Use actual review count if available, otherwise fallback to random/fake for now
                $reviewsCount = $product->reviews ? $product->reviews->count() : rand(10, 150);
            @endphp
            @include('partials.product-card', [
                'id' => $product->id, 
                'title' => $product->name, 
                'category' => $product->category->name, 
                'price' => $product->price, 
                'reviews' => $reviewsCount, 
                'image' => $imagePath, 
                'isTopSelling' => true
            ])
        @endforeach
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if(typeof Swiper !== 'undefined') {
            new Swiper('.heroSwiper', {
                slidesPerView: 1,
                loop: true,
                effect: 'fade', 
                fadeEffect: { crossFade: true },
                autoplay: { delay: 4000, disableOnInteraction: false },
                pagination: { el: '.swiper-pagination', clickable: true },
                navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' }
            });
        }
    });
</script>

@endsection
