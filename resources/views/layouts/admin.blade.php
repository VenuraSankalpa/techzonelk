<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechZone Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        darkMode: 'class',
        theme: {
          extend: {
            colors: {
              primary: '#a855f7',
              secondary: '#8b5cf6',
              darkbg: '#0f172a',
              cardbg: '#1e293b',
            }
          }
        }
      }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-[#0b0b14] text-gray-300 font-sans flex h-screen overflow-hidden">

    
    <aside class="w-64 bg-[#151a20] border-r border-gray-800 flex flex-col hidden md:flex">
        <div class="h-20 flex items-center justify-center border-b border-gray-800">
            <h1 class="text-2xl font-black text-white"><span class="text-purple-500">Tech</span>Zone <span class="text-xs text-gray-500">ADMIN</span></h1>
        </div>
        
        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-purple-600 text-white' : 'text-gray-400 hover:text-white hover:bg-gray-800' }} rounded-xl font-medium transition"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
            
            <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.products.*') && !request()->routeIs('admin.products.out-of-stock') ? 'bg-purple-600 text-white' : 'text-gray-400 hover:text-white hover:bg-gray-800' }} rounded-xl font-medium transition"><i class="fa-solid fa-box-open"></i> Products</a>
            
            <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.orders.*') ? 'bg-purple-600 text-white' : 'text-gray-400 hover:text-white hover:bg-gray-800' }} rounded-xl font-medium transition"><i class="fa-solid fa-cart-shopping"></i> Orders & Customers</a>
            
            <a href="{{ route('admin.products.out-of-stock') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.products.out-of-stock') ? 'bg-purple-600 text-white' : 'text-gray-400 hover:text-white hover:bg-gray-800' }} rounded-xl font-medium transition"><i class="fa-solid fa-exclamation-triangle"></i> Out of Stock</a>
        </nav>
        
        
        <div class="p-4 border-t border-gray-800">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-red-500/10 text-red-500 hover:bg-red-500 hover:text-white rounded-xl font-bold transition">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    
    <main class="flex-1 flex flex-col h-screen overflow-y-auto">
        
        
        <header class="h-20 bg-[#151a20] border-b border-gray-800 flex items-center justify-between px-8 shrink-0">
            <h2 class="text-xl font-bold text-white">Overview</h2>
            <div class="flex items-center gap-4">
                <a href="{{ route('shop.index') }}" target="_blank" class="text-gray-400 hover:text-white relative bg-gray-800 p-2 rounded-lg text-sm">
                    <i class="fa-solid fa-globe"></i> Visit Site
                </a>
                <div class="flex items-center gap-3 pl-4 border-l border-gray-800">
                    <div class="w-10 h-10 bg-gradient-to-tr from-purple-500 to-pink-500 rounded-full flex items-center justify-center font-bold text-white shadow-lg">A</div>
                    <div>
                        <p class="text-sm font-bold text-white">{{ auth()->user()->name ?? 'Main Admin' }}</p>
                    </div>
                </div>
            </div>
        </header>

        
        <div class="p-8">
            @yield('content')
        </div>

    </main>

</body>
</html>
