<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TechZone LK - Gaming Store</title>

    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        darkMode: 'class',
        theme: {
          extend: {
            colors: {
              primary: '#a855f7',
              secondary: '#8b5cf6',
              darkbg: '#0f172a', // Softer premium dark
              cardbg: '#1e293b', // Softer dark card
            }
          }
        }
      }
    </script>
    
    
    <style>
       
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #475569; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #a855f7; }
        
       
        .glow-primary { box-shadow: 0 0 15px rgba(168,85,247,0.4); transition: 0.3s; }
        .glow-primary:hover { box-shadow: 0 0 25px rgba(168,85,247,0.8); }
    </style>

    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-[#f8fafc] dark:bg-darkbg text-gray-900 dark:text-gray-100 font-sans transition-colors duration-300 flex flex-col min-h-screen">

    @include('partials.navbar')

    <main class="flex-grow">
        @yield('content')
    </main>

    @include('partials.footer')

    
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
      
        const themeToggleBtn = document.getElementById('theme-toggle');
        const themeToggleMobile = document.getElementById('theme-toggle-mobile');
        const htmlTag = document.documentElement;

        if (localStorage.getItem('theme') === 'light') {
            htmlTag.classList.remove('dark');
        } else {
            htmlTag.classList.add('dark');
        }

        function toggleTheme() {
            htmlTag.classList.toggle('dark');
            localStorage.setItem('theme', htmlTag.classList.contains('dark') ? 'dark' : 'light');
        }

        if (themeToggleBtn) themeToggleBtn.addEventListener('click', toggleTheme);
        if (themeToggleMobile) themeToggleMobile.addEventListener('click', toggleTheme);

      
        document.addEventListener('DOMContentLoaded', function () {
            AOS.init({ duration: 800, once: true });
        });

       

        window.toggleAuthForm = function() {}

        
        window.toggleMobileMenu = function() {
            const menu = document.getElementById('mobileMenu');
            if(menu.classList.contains('hidden')){
                menu.classList.remove('hidden');
                menu.classList.add('flex');
            } else {
                menu.classList.add('hidden');
                menu.classList.remove('flex');
            }
        }

        window.toggleMobileDropdown = function() {
            document.getElementById('mobileDropdown').classList.toggle('hidden');
        }

      
        let isAuthenticated = {{ auth()->check() ? 'true' : 'false' }}; 
        window.addToCart = function(productId, quantity = 1) {
            
            
            const qtyElement = document.getElementById('qtyValue');
            if (qtyElement && !arguments[1]) {
                quantity = parseInt(qtyElement.innerText) || 1;
            }

            fetch(`/cart/add/${productId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ quantity: quantity })
            })
            .then(async res => {
                const isRedirectedToLogin = res.redirected && res.url.includes('/login');
                
                if (res.status === 401 || res.status === 419 || isRedirectedToLogin) {
                    window.location.href = "{{ route('login') }}";
                    throw new Error('Unauthenticated');
                }
                
                const text = await res.text();
                
                
                if (text.includes('type="email"') && text.includes('password') && (text.includes('login') || text.includes('Login'))) {
                    window.location.href = "{{ route('login') }}";
                    throw new Error('Unauthenticated');
                }
                
                if (!res.ok) {
                    throw new Error('Error ' + res.status);
                }
                
                return JSON.parse(text);
            })
            .then(data => {
                if(data && data.success) {
                    
                    const cartBadge = document.getElementById('cartCounterBadge');
                    if(cartBadge) {
                        cartBadge.innerText = data.cart_qty;
                        cartBadge.classList.remove('hidden');
                    } else if (data.cart_qty > 0) {
                        // Reload to show badge if it doesn't exist
                        window.location.reload();
                    }

                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true,
                        background: '#151a20',
                        color: '#fff',
                        customClass: {
                            popup: 'rounded-xl border border-gray-800 shadow-2xl'
                        },
                        didOpen: (toast) => {
                            toast.addEventListener('mouseenter', Swal.stopTimer)
                            toast.addEventListener('mouseleave', Swal.resumeTimer)
                        }
                    });

                    Toast.fire({
                        icon: 'success',
                        title: '✨ Awesome!',
                        text: 'Product added to your cart.',
                    });
                }
            })
            .catch(err => {
                console.error(err);
                if (err.message !== 'Unauthenticated') {
                    Swal.fire({ icon: 'error', title: 'Oops...', text: 'Something went wrong!', background: '#151a20', color: '#fff' });
                }
            });
        }

      
        window.toggleWishlist = function(btn) {
            const icon = btn.querySelector('i');
            if (icon.classList.contains('fa-regular')) {
                icon.classList.remove('fa-regular');
                icon.classList.add('fa-solid', 'text-red-500');
                btn.classList.add('scale-110');
                setTimeout(() => btn.classList.remove('scale-110'), 200);
            } else {
                icon.classList.remove('fa-solid', 'text-red-500');
                icon.classList.add('fa-regular');
            }
        }
    </script>

<button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" class="fixed bottom-28 right-8 bg-gradient-to-r from-primary to-purple-500 hover:from-purple-500 hover:to-primary text-white w-14 h-14 rounded-full flex items-center justify-center shadow-[0_10px_20px_rgba(168,85,247,0.4)] hover:-translate-y-2 transition-all duration-300 z-50 group border border-white/20">
    <i class="fa-solid fa-arrow-up text-xl group-hover:animate-bounce"></i>
</button>

<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if (session('register_success') || session('login_success'))
            
           
            var duration = 3 * 1000;
            var animationEnd = Date.now() + duration;
            var defaults = { startVelocity: 30, spread: 360, ticks: 60, zIndex: 9999 };

            function randomInRange(min, max) {
                return Math.random() * (max - min) + min;
            }

            var interval = setInterval(function() {
                var timeLeft = animationEnd - Date.now();

                if (timeLeft <= 0) {
                    return clearInterval(interval);
                }

                var particleCount = 50 * (timeLeft / duration);
                confetti(Object.assign({}, defaults, { particleCount, origin: { x: randomInRange(0.1, 0.3), y: Math.random() - 0.2 } }));
                confetti(Object.assign({}, defaults, { particleCount, origin: { x: randomInRange(0.7, 0.9), y: Math.random() - 0.2 } }));
            }, 250);

            Swal.fire({
                icon: 'success',
                title: 'Welcome!',
                text: "{{ session('register_success') ?? session('login_success') }}",
                confirmButtonColor: '#a855f7', // Purple primary color
                confirmButtonText: 'OK, Let\'s Go!',
                background: '#151a20',
                color: '#fff',
                customClass: {
                    popup: 'border border-primary/30 rounded-[2rem]'
                }
            });
            
            
        @endif
    });
</script>


<script>
(function(){if(!window.chatbase||window.chatbase("getState")!=="initialized"){window.chatbase=(...arguments)=>{if(!window.chatbase.q){window.chatbase.q=[]}window.chatbase.q.push(arguments)};window.chatbase=new Proxy(window.chatbase,{get(target,prop){if(prop==="q"){return target.q}return(...args)=>target(prop,...args)}})}const onLoad=function(){const script=document.createElement("script");script.src="https://www.chatbase.co/embed.min.js";script.id="1EuRhMo6c67R75z4c7-q6";script.domain="www.chatbase.co";document.body.appendChild(script)};if(document.readyState==="complete"){onLoad()}else{window.addEventListener("load",onLoad)}})();
</script>

</body>
</html>
