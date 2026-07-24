<nav class="sticky top-0 z-50 bg-white/80 dark:bg-cardbg/80 backdrop-blur-lg border-b border-gray-200 dark:border-gray-800 shadow-sm transition-colors duration-300">
    <div class="container mx-auto px-4 py-3 flex items-center justify-between">
        
        <a href="{{ url('/') }}" class="flex items-center gap-3 group">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 50 50" class="w-10 h-10 transform group-hover:rotate-12 transition-transform duration-300">
                <defs>
                    <linearGradient id="techZoneGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#4f46e5" />
                        <stop offset="50%" stop-color="#a855f7" />
                        <stop offset="100%" stop-color="#06b6d4" />
                    </linearGradient>
                </defs>
                <polygon points="25,2 47,13 47,37 25,48 3,37 3,13" fill="none" stroke="url(#techZoneGrad)" stroke-width="3.5" stroke-linejoin="round"/>
                <path d="M25,10 V22 M15,28 L25,22 L35,28 M25,22 V38" stroke="url(#techZoneGrad)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                <circle cx="25" cy="22" r="2.5" fill="#06b6d4" class="animate-pulse" />
            </svg>
            <span class="text-2xl font-black tracking-tighter text-gray-950 dark:text-white transition-colors">
                TechZone<span class="bg-gradient-to-r from-indigo-500 via-purple-500 to-cyan-400 bg-clip-text text-transparent">LK</span>
            </span>
        </a>

        
        <div class="hidden md:flex items-center gap-6 lg:gap-8 font-medium">
            <a href="{{ url('/') }}" class="relative text-sm lg:text-base transition-colors pb-1 {{ request()->is('/') || request()->is('') ? 'text-primary font-black after:absolute after:bottom-0 after:left-0 after:w-full after:h-0.5 after:bg-primary after:rounded-full' : 'text-gray-700 dark:text-gray-300 hover:text-primary' }}">Home</a>
            
            <a href="{{ url('/products/all') }}" class="relative text-sm lg:text-base transition-colors pb-1 {{ request()->is('products*') ? 'text-primary font-black after:absolute after:bottom-0 after:left-0 after:w-full after:h-0.5 after:bg-primary after:rounded-full' : 'text-gray-700 dark:text-gray-300 hover:text-primary' }}">Products</a>
            
            <a href="{{ url('/about') }}" class="relative text-sm lg:text-base transition-colors pb-1 {{ request()->is('about') ? 'text-primary font-black after:absolute after:bottom-0 after:left-0 after:w-full after:h-0.5 after:bg-primary after:rounded-full' : 'text-gray-700 dark:text-gray-300 hover:text-primary' }}">About Us</a>
            
            <a href="{{ url('/services') }}" class="relative text-sm lg:text-base transition-colors pb-1 {{ request()->is('services') ? 'text-primary font-black after:absolute after:bottom-0 after:left-0 after:w-full after:h-0.5 after:bg-primary after:rounded-full' : 'text-gray-700 dark:text-gray-300 hover:text-primary' }}">Services</a>
            
            <a href="{{ url('/blogs') }}" class="relative text-sm lg:text-base transition-colors pb-1 {{ request()->is('blogs*') ? 'text-primary font-black after:absolute after:bottom-0 after:left-0 after:w-full after:h-0.5 after:bg-primary after:rounded-full' : 'text-gray-700 dark:text-gray-300 hover:text-primary' }}">Blogs</a>
            
            <a href="{{ url('/contact') }}" class="relative text-sm lg:text-base transition-colors pb-1 {{ request()->is('contact') ? 'text-primary font-black after:absolute after:bottom-0 after:left-0 after:w-full after:h-0.5 after:bg-primary after:rounded-full' : 'text-gray-700 dark:text-gray-300 hover:text-primary' }}">Contact</a>
        </div>

        
        <div class="flex items-center gap-3 lg:gap-4">
            <button id="theme-toggle" class="w-10 h-10 rounded-full flex items-center justify-center bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-yellow-400 hover:bg-gray-200 dark:hover:bg-gray-700 transition">
                <i class="fa-solid fa-moon dark:hidden"></i>
                <i class="fa-solid fa-sun hidden dark:block"></i>
            </button>

            
            <a href="{{ route('cart.index') }}" class="relative w-10 h-10 rounded-full flex items-center justify-center text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                <i class="fa-solid fa-cart-shopping text-lg"></i>
                @auth
                    @php 
                        $cartQty = \App\Models\Cart::where('user_id', auth()->id())->first()?->items->sum('quantity') ?? 0; 
                    @endphp
                    @if($cartQty > 0)
                        <span id="cartCounterBadge" class="absolute top-0 right-0 bg-red-500 text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center">{{ $cartQty }}</span>
                    @else
                        <span id="cartCounterBadge" class="hidden absolute top-0 right-0 bg-red-500 text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center">0</span>
                    @endif
                @endauth
            </a>

            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ url('/admin/products') }}" class="hidden md:block bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded-lg font-bold transition text-sm border border-gray-700">
                        Admin Panel
                    </a>
                @endif
                
                @if(auth()->user()->role !== 'admin')
                    <a href="{{ url('/my-orders') }}" class="hidden md:block bg-gradient-to-r from-primary to-secondary hover:shadow-lg hover:shadow-primary/40 text-white px-5 py-2 rounded-lg font-bold transition-all transform hover:-translate-y-0.5 text-sm lg:text-base">
                        Account
                    </a>
                @endif
                
                <form action="{{ route('logout') }}" method="POST" class="hidden md:block m-0 ml-2">
                    @csrf
                    <button type="submit" class="text-gray-500 hover:text-red-500 font-bold transition"><i class="fa-solid fa-right-from-bracket"></i></button>
                </form>
            @else
                
                <a href="{{ url('/login') }}" class="hidden md:block bg-gradient-to-r from-primary to-secondary hover:shadow-lg hover:shadow-primary/40 text-white px-5 py-2 rounded-lg font-bold transition-all transform hover:-translate-y-0.5 text-sm lg:text-base">
                    Login
                </a>
            @endauth

            <button onclick="toggleMobileMenu()" class="md:hidden text-gray-700 dark:text-gray-300 text-2xl ml-2">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </div>

    
    <div id="mobileMenu" class="hidden flex-col bg-white dark:bg-cardbg border-t border-gray-100 dark:border-gray-800 absolute w-full left-0 top-full shadow-2xl">
        <div class="flex flex-col p-4 gap-2 font-medium">
            <a href="{{ url('/') }}" class="px-4 py-3 rounded-lg font-bold flex items-center justify-between {{ request()->is('/') || request()->is('') ? 'bg-primary/10 text-primary border-l-4 border-primary' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800' }}">Home</a>
            <a href="{{ url('/products/all') }}" class="px-4 py-3 rounded-lg font-bold flex items-center justify-between {{ request()->is('products*') ? 'bg-primary/10 text-primary border-l-4 border-primary' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800' }}">Products</a>
            <a href="{{ url('/about') }}" class="px-4 py-3 rounded-lg font-bold flex items-center justify-between {{ request()->is('about') ? 'bg-primary/10 text-primary border-l-4 border-primary' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800' }}">About Us</a>
            <a href="{{ url('/services') }}" class="px-4 py-3 rounded-lg font-bold flex items-center justify-between {{ request()->is('services') ? 'bg-primary/10 text-primary border-l-4 border-primary' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800' }}">Services</a>
            <a href="{{ url('/blogs') }}" class="px-4 py-3 rounded-lg font-bold flex items-center justify-between {{ request()->is('blogs*') ? 'bg-primary/10 text-primary border-l-4 border-primary' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800' }}">Blogs</a>
            <a href="{{ url('/contact') }}" class="px-4 py-3 rounded-lg font-bold flex items-center justify-between {{ request()->is('contact') ? 'bg-primary/10 text-primary border-l-4 border-primary' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800' }}">Contact</a>

            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ url('/admin/products') }}" class="mt-4 bg-gray-800 text-white py-3 rounded-lg font-bold w-full text-center block border border-gray-700">Admin Panel</a>
                @endif
                @if(auth()->user()->role !== 'admin')
                    <a href="{{ url('/my-orders') }}" class="mt-4 bg-primary text-white py-3 rounded-lg font-bold w-full text-center block">Account</a>
                @endif
                <form action="{{ route('logout') }}" method="POST" class="mt-2 w-full m-0">
                    @csrf
                    <button type="submit" class="bg-gray-800 hover:bg-red-500 text-white py-3 rounded-lg font-bold w-full transition">Logout</button>
                </form>
            @else
                <a href="{{ url('/login') }}" class="mt-4 bg-primary text-white py-3 rounded-lg font-bold w-full text-center block">Login</a>
            @endauth
        </div>
    </div>
</nav>