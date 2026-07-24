@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12">
    
    
    <nav class="text-sm text-gray-500 mb-8 font-medium">
        <a href="/" class="hover:text-primary transition">Home</a> 
        <i class="fa-solid fa-chevron-right text-[10px] mx-3 opacity-50"></i>
        <a href="/products/{{ strtolower(request('category', 'all')) }}" class="hover:text-primary transition">Products</a> 
        <i class="fa-solid fa-chevron-right text-[10px] mx-3 opacity-50"></i>
        <span class="text-gray-900 dark:text-white">{{ request('title', 'Gaming Product') }}</span>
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
                        
                        
                        <img id="mainProductImage" src="{{ request('image', asset('assets/images/banners/image3.png')) }}" alt="{{ request('title', 'Product') }}" class="relative z-10 max-h-full object-contain drop-shadow-2xl transition-transform duration-200 mix-blend-multiply">
                    </div>
                    
                    
                    <div class="flex gap-4 mt-6 overflow-x-auto justify-center pb-2">
                        <div onclick="changeMainImage(this)" class="thumbnail-btn bg-white rounded-2xl w-16 h-16 md:w-20 md:h-20 flex items-center justify-center p-2 border-2 border-primary cursor-pointer transition-all shrink-0"><img src="{{ request('image', asset('assets/images/banners/image3.png')) }}" class="max-h-full object-contain mix-blend-multiply"></div>
                        <div onclick="changeMainImage(this)" class="thumbnail-btn bg-white rounded-2xl w-16 h-16 md:w-20 md:h-20 flex items-center justify-center p-2 border border-gray-200 dark:border-gray-800 cursor-pointer opacity-60 hover:opacity-100 transition-all shrink-0"><img src="{{ request('image', asset('assets/images/banners/image3.png')) }}" class="max-h-full object-contain mix-blend-multiply"></div>
                        <div onclick="changeMainImage(this)" class="thumbnail-btn bg-white rounded-2xl w-16 h-16 md:w-20 md:h-20 flex items-center justify-center p-2 border border-gray-200 dark:border-gray-800 cursor-pointer opacity-60 hover:opacity-100 transition-all shrink-0"><img src="{{ request('image', asset('assets/images/banners/image3.png')) }}" class="max-h-full object-contain mix-blend-multiply"></div>
                        <div onclick="changeMainImage(this)" class="thumbnail-btn bg-white rounded-2xl w-16 h-16 md:w-20 md:h-20 flex items-center justify-center p-2 border border-gray-200 dark:border-gray-800 cursor-pointer opacity-60 hover:opacity-100 transition-all shrink-0"><img src="{{ request('image', asset('assets/images/banners/image3.png')) }}" class="max-h-full object-contain mix-blend-multiply"></div>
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
            </script>
            
            
            <div class="lg:col-span-5 flex flex-col justify-center">
                
                <p class="text-gray-500 dark:text-gray-400 text-sm font-medium mb-2">Your ultimate tech adventure awaits</p>
                
                <h1 class="text-4xl lg:text-6xl font-black text-gray-900 dark:text-white mb-6 leading-[1.1] uppercase tracking-tight">{{ request('title', 'Gaming Product') }}</h1>
                
                
                <div class="flex flex-wrap items-center gap-4 mb-8">
                    <span class="bg-primary/10 text-primary dark:bg-primary/20 dark:text-purple-300 text-xs font-bold px-4 py-1.5 rounded-full uppercase tracking-wide border border-primary/20">{{ request('category', 'Category') }}</span>
                    <div class="w-1.5 h-1.5 bg-gray-300 dark:bg-gray-700 rounded-full"></div>
                    <div class="flex items-center gap-1 text-yellow-400 text-sm">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star-half-stroke"></i>
                    </div>
                    <span class="text-gray-500 dark:text-gray-400 text-sm font-medium">({{ request('reviews', '100') }} Reviews)</span>
                    <div class="w-1.5 h-1.5 bg-gray-300 dark:bg-gray-700 rounded-full"></div>
                    <span class="text-green-500 text-sm font-bold flex items-center gap-1.5"><i class="fa-solid fa-circle-check"></i>In Stock</span>
                </div>
                
                
                <div class="text-4xl lg:text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-pink-500 mb-8">
                    LKR {{ number_format(floatval(request('price', 0))) }}
                </div>
                
                
                <p class="text-gray-600 dark:text-gray-400 mb-8 leading-relaxed text-lg">Dominate the digital battlefield with our premium selection. Engineered for serious performance and real-world durability, this powerhouse features lightning-fast processing and advanced graphics. Whether you are playing the latest AAA titles or multitasking heavy workloads, the fluid display and premium toughness ensure you stay ahead of the competition without breaking a sweat.</p>
                
                
                <h3 class="font-bold text-gray-900 dark:text-white mb-4">Key Specifications</h3>
                <ul class="flex flex-col gap-3 text-sm text-gray-600 dark:text-gray-400 mb-10 ml-2">
                    <li class="flex items-start gap-3"><i class="fa-solid fa-shield-halved text-primary mt-1"></i> <span><strong>Military-Grade Toughness:</strong> MIL-STD-810H certified durability to withstand everyday bumps and knocks.</span></li>
                    <li class="flex items-start gap-3"><i class="fa-solid fa-fan text-primary mt-1"></i> <span><strong>Advanced Cooling:</strong> Self-cleaning dual fans with anti-dust technology for peak performance.</span></li>
                    <li class="flex items-start gap-3"><i class="fa-solid fa-display text-primary mt-1"></i> <span><strong>Fluid Display:</strong> High refresh rate IPS-level screen with Adaptive-Sync for buttery-smooth gameplay.</span></li>
                    <li class="flex items-start gap-3"><i class="fa-solid fa-battery-full text-primary mt-1"></i> <span><strong>All-Day Power:</strong> High-capacity battery combined with energy-efficient processors.</span></li>
                </ul>
                
                <hr class="border-gray-100 dark:border-gray-800/60 mb-8">
                
                
                <div class="flex items-center gap-4">
                    
                    <div class="flex items-center bg-gray-50 dark:bg-[#151a20] rounded-2xl h-14 border border-gray-200 dark:border-gray-800/50">
                        <button class="px-5 text-gray-500 hover:text-primary transition-colors text-lg"><i class="fa-solid fa-minus"></i></button>
                        <span class="w-10 text-center font-bold text-lg text-gray-900 dark:text-white">1</span>
                        <button class="px-5 text-gray-500 hover:text-primary transition-colors text-lg"><i class="fa-solid fa-plus"></i></button>
                    </div>
                    
                    
                    <button class="flex-1 bg-gradient-to-r from-primary to-secondary text-white h-14 rounded-2xl font-bold text-lg hover:shadow-[0_10px_30px_-10px_rgba(168,85,247,0.5)] hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-3">
                        <i class="fa-solid fa-cart-shopping"></i> Add to Cart
                    </button>
                </div>
                
            </div>
        </div>
    </div>
    </div>

    
    <div class="mt-8 bg-white dark:bg-[#0b0b14] border border-gray-100 dark:border-gray-800/60 rounded-[2rem] p-6 lg:p-12 shadow-xl mb-12">
        <h2 class="text-3xl font-black text-gray-900 dark:text-white mb-8">Technical Specifications</h2>
        
        <div class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-800/60">
            <table class="w-full text-left text-sm lg:text-base border-collapse">
                <tbody class="text-gray-700 dark:text-gray-300">
                    <tr class="border-b border-gray-200 dark:border-gray-800/60 hover:bg-gray-50 dark:hover:bg-[#151a20] transition-colors">
                        <td class="py-4 px-6 font-bold text-gray-900 dark:text-gray-100 w-1/3 bg-gray-50/80 dark:bg-[#11161d]/80 border-r border-gray-200 dark:border-gray-800/60">Processor / Chipset</td>
                        <td class="py-4 px-6">{{ request('category') == 'Smartphone' ? 'A17 Pro / Snapdragon 8 Gen 3' : 'Intel Core i7 / AMD Ryzen 7' }}</td>
                    </tr>
                    <tr class="border-b border-gray-200 dark:border-gray-800/60 hover:bg-gray-50 dark:hover:bg-[#151a20] transition-colors">
                        <td class="py-4 px-6 font-bold text-gray-900 dark:text-gray-100 bg-gray-50/80 dark:bg-[#11161d]/80 border-r border-gray-200 dark:border-gray-800/60">RAM Memory</td>
                        <td class="py-4 px-6">{{ request('category') == 'Smartphone' ? '8GB / 12GB LPDDR5' : '16GB / 32GB DDR5 5600MHz' }}</td>
                    </tr>
                    <tr class="border-b border-gray-200 dark:border-gray-800/60 hover:bg-gray-50 dark:hover:bg-[#151a20] transition-colors">
                        <td class="py-4 px-6 font-bold text-gray-900 dark:text-gray-100 bg-gray-50/80 dark:bg-[#11161d]/80 border-r border-gray-200 dark:border-gray-800/60">Storage (ROM / Hard Disk)</td>
                        <td class="py-4 px-6">1TB NVMe PCIe 4.0 SSD</td>
                    </tr>
                    <tr class="border-b border-gray-200 dark:border-gray-800/60 hover:bg-gray-50 dark:hover:bg-[#151a20] transition-colors">
                        <td class="py-4 px-6 font-bold text-gray-900 dark:text-gray-100 bg-gray-50/80 dark:bg-[#11161d]/80 border-r border-gray-200 dark:border-gray-800/60">Graphics / Camera</td>
                        <td class="py-4 px-6">{{ request('category') == 'Smartphone' ? '48MP Main + 12MP Ultra Wide + 12MP Telephoto' : 'NVIDIA GeForce RTX 4060 / 4070 8GB GDDR6' }}</td>
                    </tr>
                    <tr class="border-b border-gray-200 dark:border-gray-800/60 hover:bg-gray-50 dark:hover:bg-[#151a20] transition-colors">
                        <td class="py-4 px-6 font-bold text-gray-900 dark:text-gray-100 bg-gray-50/80 dark:bg-[#11161d]/80 border-r border-gray-200 dark:border-gray-800/60">Display</td>
                        <td class="py-4 px-6">{{ request('category') == 'Smartphone' ? '6.7-inch Super Retina XDR OLED, 120Hz' : '15.6" / 16" QHD+ (2560x1600) 165Hz IPS-level' }}</td>
                    </tr>
                    <tr class="border-b border-gray-200 dark:border-gray-800/60 hover:bg-gray-50 dark:hover:bg-[#151a20] transition-colors">
                        <td class="py-4 px-6 font-bold text-gray-900 dark:text-gray-100 bg-gray-50/80 dark:bg-[#11161d]/80 border-r border-gray-200 dark:border-gray-800/60">Battery Performance</td>
                        <td class="py-4 px-6">{{ request('category') == 'Smartphone' ? '4422 mAh with 27W Fast Charging' : '90Whr 4-cell Li-ion, 240W AC Adapter' }}</td>
                    </tr>
                    <tr class="border-b border-gray-200 dark:border-gray-800/60 hover:bg-gray-50 dark:hover:bg-[#151a20] transition-colors">
                        <td class="py-4 px-6 font-bold text-gray-900 dark:text-gray-100 bg-gray-50/80 dark:bg-[#11161d]/80 border-r border-gray-200 dark:border-gray-800/60">Recommended Users</td>
                        <td class="py-4 px-6">Professional Gamers, Content Creators, Power Users</td>
                    </tr>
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
                <form class="flex flex-col gap-5">
                    
                    <div>
                        <label class="block text-sm font-bold text-gray-500 mb-2">Rating</label>
                        <div class="flex gap-2 text-2xl text-gray-300 dark:text-gray-600 cursor-pointer transition-colors">
                            <i class="fa-solid fa-star hover:text-yellow-400 text-yellow-400"></i>
                            <i class="fa-solid fa-star hover:text-yellow-400 text-yellow-400"></i>
                            <i class="fa-solid fa-star hover:text-yellow-400 text-yellow-400"></i>
                            <i class="fa-solid fa-star hover:text-yellow-400 text-yellow-400"></i>
                            <i class="fa-solid fa-star hover:text-yellow-400 text-yellow-400"></i>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-500 mb-2">Your Name</label>
                        <input type="text" class="w-full bg-white dark:bg-[#1a1f26] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-primary transition-colors" placeholder="John Doe">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-500 mb-2">Your Review</label>
                        <textarea rows="4" class="w-full bg-white dark:bg-[#1a1f26] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-primary transition-colors" placeholder="What do you think about this product?"></textarea>
                    </div>
                    <button type="button" class="bg-primary hover:bg-secondary text-white font-bold py-3.5 rounded-xl transition-colors mt-2 shadow-lg shadow-primary/30">Submit Review</button>
                </form>
            </div>

            
            <div class="lg:col-span-2 flex flex-col gap-6">
                
                <div class="bg-gray-50 dark:bg-[#151a20] p-6 rounded-2xl border border-gray-200 dark:border-gray-800 hover:border-primary/50 transition-colors">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-gradient-to-tr from-primary to-purple-500 rounded-full flex items-center justify-center text-white font-bold text-lg shadow-md">S</div>
                            <div>
                                <h4 class="text-gray-900 dark:text-white font-bold">Supun Silva</h4>
                                <span class="text-xs text-gray-500 font-medium">2 days ago</span>
                            </div>
                        </div>
                        <div class="text-yellow-400 text-sm"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400 leading-relaxed text-sm">Absolutely amazing product! The performance is out of this world and the delivery was very fast. Highly recommend TechZone LK!</p>
                </div>
                
                
                <div class="bg-gray-50 dark:bg-[#151a20] p-6 rounded-2xl border border-gray-200 dark:border-gray-800 hover:border-cyan-500/50 transition-colors">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-gradient-to-tr from-cyan-500 to-blue-500 rounded-full flex items-center justify-center text-white font-bold text-lg shadow-md">M</div>
                            <div>
                                <h4 class="text-gray-900 dark:text-white font-bold">Malithi Perera</h4>
                                <span class="text-xs text-gray-500 font-medium">1 week ago</span>
                            </div>
                        </div>
                        <div class="text-yellow-400 text-sm"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-regular fa-star text-gray-400"></i></div>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400 leading-relaxed text-sm">Great build quality. Got it on a discount. Only issue was setting it up took a bit of time, but their customer support helped me out.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection