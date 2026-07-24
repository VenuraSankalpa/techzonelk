@extends('layouts.app')

@section('content')


<section class="relative py-24 bg-white dark:bg-darkbg overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-primary/5 via-transparent to-cyan-500/5 pointer-events-none"></div>
    <div class="container mx-auto px-4 text-center relative z-10" data-aos="fade-up">
        <span class="inline-block bg-primary/10 text-primary text-xs font-black uppercase tracking-widest px-4 py-2 rounded-full mb-6">TechZone LK Blog</span>
        <h1 class="text-6xl font-black text-gray-900 dark:text-white mb-6 leading-tight">
            Tech <span class="text-primary">Insights</span> &<br>Gaming <span class="text-cyan-500">News</span>
        </h1>
        <p class="text-gray-500 dark:text-gray-400 max-w-2xl mx-auto text-lg">
            Stay ahead with the latest reviews, guides, and tips from Sri Lanka's 1 tech destination.
        </p>
    </div>
</section>


<section class="pb-16 bg-white dark:bg-darkbg">
    <div class="container mx-auto px-4">
        <div class="relative rounded-3xl overflow-hidden border border-gray-200 dark:border-gray-800 group cursor-pointer hover:border-primary transition-all duration-500 shadow-xl" data-aos="fade-up">
            <div class="h-96 overflow-hidden">
                <img src="https://images.unsplash.com/photo-1542751110-97427bbecf20?w=1200&auto=format&fit=crop&q=80"
                     alt="Featured Post"
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent"></div>
            <div class="absolute bottom-0 left-0 p-10">
                <span class="inline-block bg-primary text-white text-xs font-black uppercase tracking-widest px-3 py-1 rounded-full mb-4">Featured</span>
                <h2 class="text-4xl font-black text-white mb-3 max-w-2xl leading-tight group-hover:text-primary transition-colors duration-300">
                    Ultimate Gaming PC Build Guide 2025  From Budget to Beast
                </h2>
                <p class="text-gray-300 text-sm max-w-xl leading-relaxed mb-5">
                    Everything you need to know about building your dream gaming rig in Sri Lanka.
                </p>
                <div class="flex items-center gap-6">
                    <span class="text-gray-400 text-xs font-bold uppercase tracking-wider">June 10, 2025</span>
                    <span class="text-gray-600">•</span>
                    <span class="text-gray-400 text-xs font-bold uppercase tracking-wider">8 min read</span>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="py-16 bg-gray-50 dark:bg-darkbg"
    x-data="{
        open: false,
        blog: {},
        openBlog(data) {
            this.blog = data;
            this.open = true;
            document.body.style.overflow = 'hidden';
        },
        closeBlog() {
            this.open = false;
            document.body.style.overflow = '';
        }
    }">

    <div class="container mx-auto px-4">

        <div class="flex items-center justify-between mb-12" data-aos="fade-up">
            <h2 class="text-3xl font-black text-gray-900 dark:text-white">Latest <span class="text-primary">Articles</span></h2>
            <div class="flex gap-2">
                <button class="px-4 py-2 rounded-xl bg-primary text-white text-xs font-bold uppercase tracking-wider">All</button>
                <button class="px-4 py-2 rounded-xl bg-gray-200 dark:bg-gray-800 text-gray-600 dark:text-gray-400 text-xs font-bold uppercase tracking-wider hover:bg-primary hover:text-white transition-colors">Reviews</button>
                <button class="px-4 py-2 rounded-xl bg-gray-200 dark:bg-gray-800 text-gray-600 dark:text-gray-400 text-xs font-bold uppercase tracking-wider hover:bg-primary hover:text-white transition-colors">Guides</button>
                <button class="px-4 py-2 rounded-xl bg-gray-200 dark:bg-gray-800 text-gray-600 dark:text-gray-400 text-xs font-bold uppercase tracking-wider hover:bg-primary hover:text-white transition-colors">News</button>
            </div>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

            
            <div @click="openBlog({
                    image: 'https://images.unsplash.com/photo-1587202372616-b43abea06c2a?w=900&auto=format&fit=crop&q=80',
                    badge: 'Review', badgeColor: 'text-primary bg-primary/10',
                    title: 'RTX 4090 Review — Is It Worth the Price in 2025?',
                    date: 'May 28, 2025', read: '6 min read',
                    content: 'The RTX 4090 is the most powerful consumer GPU NVIDIA has ever released. After 30 days of intensive testing across gaming, 3D rendering, and video editing workloads, we can confidently say it delivers exceptional performance. In games like Cyberpunk 2077 and Alan Wake 2 at 4K ultra settings, it averaged over 90 FPS  a first for any single GPU. However, with a price tag exceeding Rs. 300,000 in Sri Lanka, it is primarily suited for professionals and hardcore enthusiasts. For most gamers, the RTX 4070 Ti Super remains the better value pick. But if you want the absolute best and money is no object  the RTX 4090 is unmatched.'
                })"
                class="bg-white dark:bg-cardbg rounded-3xl border border-gray-200 dark:border-gray-800 overflow-hidden hover:border-primary hover:shadow-[0_0_30px_rgba(168,85,247,0.15)] transition-all duration-300 group cursor-pointer" data-aos="fade-up" data-aos-delay="100">
                <div class="h-52 overflow-hidden bg-zinc-900">
                    <img src="https://images.unsplash.com/photo-1587202372616-b43abea06c2a?w=600&auto=format&fit=crop&q=80"
                         alt="Gaming GPU" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-90 group-hover:opacity-100">
                </div>
                <div class="p-6">
                    <span class="inline-block bg-primary/10 text-primary text-[10px] font-black uppercase tracking-widest px-3 py-1 rounded-full mb-3">Review</span>
                    <h3 class="text-lg font-black text-gray-900 dark:text-white mb-2 group-hover:text-primary transition-colors leading-snug">RTX 4090 Review  Is It Worth the Price in 2025?</h3>
                    <p class="text-gray-500 dark:text-gray-400 text-sm leading-relaxed mb-4">We tested the most powerful GPU on the market. Here's what we found after 30 days of testing.</p>
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100 dark:border-gray-800">
                        <span class="text-gray-400 text-xs font-bold">May 28, 2025</span>
                        <span class="text-primary text-xs font-black uppercase tracking-wider">Read More →</span>
                    </div>
                </div>
            </div>

            
            <div @click="openBlog({
                    image: 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=900&auto=format&fit=crop&q=80',
                    badge: 'Guide', badgeColor: 'text-cyan-500 bg-cyan-500/10',
                    title: 'Best Laptops for University Students in Sri Lanka 2025',
                    date: 'May 15, 2025', read: '5 min read',
                    content: 'Choosing the right laptop as a university student in Sri Lanka can be overwhelming given the wide range of options. For students in IT and engineering, we recommend the ASUS VivoBook 15 or the Lenovo IdeaPad 5  both offer solid performance for coding, data science projects, and multitasking within a budget under Rs. 150,000. For design students who need color accuracy, the MacBook Air M2 or Dell XPS 13 are excellent choices. Battery life is crucial for long lecture days, and both the MacBook Air and HP Envy 13 deliver 10+ hours easily. Always prioritize RAM (minimum 8GB, ideally 16GB), SSD storage, and a good display over raw processor speed for everyday student tasks.'
                })"
                class="bg-white dark:bg-cardbg rounded-3xl border border-gray-200 dark:border-gray-800 overflow-hidden hover:border-cyan-500 hover:shadow-[0_0_30px_rgba(6,182,212,0.15)] transition-all duration-300 group cursor-pointer" data-aos="fade-up" data-aos-delay="200">
                <div class="h-52 overflow-hidden bg-zinc-900">
                    <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=600&auto=format&fit=crop&q=80"
                         alt="Student Laptop" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-90 group-hover:opacity-100">
                </div>
                <div class="p-6">
                    <span class="inline-block bg-cyan-500/10 text-cyan-500 text-[10px] font-black uppercase tracking-widest px-3 py-1 rounded-full mb-3">Guide</span>
                    <h3 class="text-lg font-black text-gray-900 dark:text-white mb-2 group-hover:text-cyan-500 transition-colors leading-snug">Best Laptops for University Students in Sri Lanka 2025</h3>
                    <p class="text-gray-500 dark:text-gray-400 text-sm leading-relaxed mb-4">From budget-friendly picks to premium powerhouses  we break down the top laptops for every student.</p>
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100 dark:border-gray-800">
                        <span class="text-gray-400 text-xs font-bold">May 15, 2025</span>
                        <span class="text-cyan-500 text-xs font-black uppercase tracking-wider">Read More →</span>
                    </div>
                </div>
            </div>

            
            <div @click="openBlog({
                    image: 'https://images.unsplash.com/photo-1597872200969-2b65d56bd16b?w=900&auto=format&fit=crop&q=80',
                    badge: 'Tips', badgeColor: 'text-orange-500 bg-orange-500/10',
                    title: 'How to Fix an Overheating PC — Expert Repair Guide',
                    date: 'May 02, 2025', read: '4 min read',
                    content: 'Overheating is one of the most common PC problems we see at TechZone LK. The main culprits are dried-out thermal paste, clogged air vents, and failing fans. First, open your case and use compressed air to clean all dust from heatsinks and fans. If your CPU temperatures exceed 90°C under load, the thermal paste likely needs replacing  a simple Rs. 500-1000 fix that dramatically reduces temperatures. Ensure your case has proper airflow with at least one intake and one exhaust fan. For laptops, a cooling pad helps significantly. If problems persist after cleaning and repasting, the heatsink itself may be warped or the fan may need replacement  both services we offer at our store.'
                })"
                class="bg-white dark:bg-cardbg rounded-3xl border border-gray-200 dark:border-gray-800 overflow-hidden hover:border-orange-500 hover:shadow-[0_0_30px_rgba(249,115,22,0.15)] transition-all duration-300 group cursor-pointer" data-aos="fade-up" data-aos-delay="300">
                <div class="h-52 overflow-hidden bg-zinc-900">
                    <img src="https://images.unsplash.com/photo-1597872200969-2b65d56bd16b?w=600&auto=format&fit=crop&q=80"
                         alt="PC Repair" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-90 group-hover:opacity-100">
                </div>
                <div class="p-6">
                    <span class="inline-block bg-orange-500/10 text-orange-500 text-[10px] font-black uppercase tracking-widest px-3 py-1 rounded-full mb-3">Tips</span>
                    <h3 class="text-lg font-black text-gray-900 dark:text-white mb-2 group-hover:text-orange-500 transition-colors leading-snug">How to Fix an Overheating PC  Expert Repair Guide</h3>
                    <p class="text-gray-500 dark:text-gray-400 text-sm leading-relaxed mb-4">Is your PC shutting down due to heat? Follow our step-by-step guide to fix overheating issues.</p>
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100 dark:border-gray-800">
                        <span class="text-gray-400 text-xs font-bold">May 02, 2025</span>
                        <span class="text-orange-500 text-xs font-black uppercase tracking-wider">Read More →</span>
                    </div>
                </div>
            </div>

            
            <div @click="openBlog({
                    image: 'https://images.unsplash.com/photo-1574944985070-8f3ebc6b79d2?w=900&auto=format&fit=crop&q=80',
                    badge: 'News', badgeColor: 'text-green-500 bg-green-500/10',
                    title: 'Top 5 Smartphones Under Rs. 50,000 in Sri Lanka',
                    date: 'Apr 20, 2025', read: '4 min read',
                    content: 'The mid-range smartphone market in Sri Lanka has never been more competitive. Our top 5 picks under Rs. 50,000 are: 1) Samsung Galaxy A55  best all-rounder with excellent camera and 5 years of OS updates. 2) Redmi Note 13 Pro — best camera-to-price ratio with 200MP sensor. 3) Realme 12 Pro — best for gaming with 120Hz AMOLED display. 4) POCO X6 — best performance with Snapdragon 7s Gen 2. 5) OnePlus Nord CE4 — best for clean software experience and fast charging. All five are available at TechZone LK with official warranty and competitive pricing.'
                })"
                class="bg-white dark:bg-cardbg rounded-3xl border border-gray-200 dark:border-gray-800 overflow-hidden hover:border-green-500 hover:shadow-[0_0_30px_rgba(34,197,94,0.15)] transition-all duration-300 group cursor-pointer" data-aos="fade-up" data-aos-delay="400">
                <div class="h-52 overflow-hidden bg-zinc-900">
                    <img src="https://images.unsplash.com/photo-1574944985070-8f3ebc6b79d2?w=600&auto=format&fit=crop&q=80"
                         alt="Smartphones" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-90 group-hover:opacity-100">
                </div>
                <div class="p-6">
                    <span class="inline-block bg-green-500/10 text-green-500 text-[10px] font-black uppercase tracking-widest px-3 py-1 rounded-full mb-3">News</span>
                    <h3 class="text-lg font-black text-gray-900 dark:text-white mb-2 group-hover:text-green-500 transition-colors leading-snug">Top 5 Smartphones Under Rs. 50,000 in Sri Lanka</h3>
                    <p class="text-gray-500 dark:text-gray-400 text-sm leading-relaxed mb-4">Looking for the best value smartphone? We compare the top 5 picks available right now at TechZone LK.</p>
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100 dark:border-gray-800">
                        <span class="text-gray-400 text-xs font-bold">Apr 20, 2025</span>
                        <span class="text-green-500 text-xs font-black uppercase tracking-wider">Read More →</span>
                    </div>
                </div>
            </div>

            
            <div @click="openBlog({
                    image: 'https://images.unsplash.com/photo-1618366712010-f4ae9c647dcb?w=900&auto=format&fit=crop&q=80',
                    badge: 'Review', badgeColor: 'text-pink-500 bg-pink-500/10',
                    title: 'Best Gaming Headsets for 2025 — Sound Tested',
                    date: 'Apr 10, 2025', read: '5 min read',
                    content: 'We spent three weeks testing 10 gaming headsets across all price ranges to bring you the definitive ranking for 2025. For premium audio, the SteelSeries Arctis Nova Pro Wireless stands above all  its dual wireless system and Active Noise Cancellation are unmatched. For mid-range, the HyperX Cloud III delivers punchy bass and a comfortable fit for long sessions. Budget pick goes to the Redragon H510 Zeus, which punches well above its Rs. 7,000 price point. For Sri Lankan gamers, all three are available at TechZone LK. Virtual surround sound is great for FPS games, but stereo often sounds more natural for music and movies  consider your main use case before buying.'
                })"
                class="bg-white dark:bg-cardbg rounded-3xl border border-gray-200 dark:border-gray-800 overflow-hidden hover:border-pink-500 hover:shadow-[0_0_30px_rgba(236,72,153,0.15)] transition-all duration-300 group cursor-pointer" data-aos="fade-up" data-aos-delay="500">
                <div class="h-52 overflow-hidden bg-zinc-900">
                    <img src="https://images.unsplash.com/photo-1618366712010-f4ae9c647dcb?w=600&auto=format&fit=crop&q=80"
                         alt="Gaming Headset" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-90 group-hover:opacity-100">
                </div>
                <div class="p-6">
                    <span class="inline-block bg-pink-500/10 text-pink-500 text-[10px] font-black uppercase tracking-widest px-3 py-1 rounded-full mb-3">Review</span>
                    <h3 class="text-lg font-black text-gray-900 dark:text-white mb-2 group-hover:text-pink-500 transition-colors leading-snug">Best Gaming Headsets for 2025 — Sound Tested</h3>
                    <p class="text-gray-500 dark:text-gray-400 text-sm leading-relaxed mb-4">We tested 10 gaming headsets across all price ranges. Here are our top picks for immersive audio.</p>
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100 dark:border-gray-800">
                        <span class="text-gray-400 text-xs font-bold">Apr 10, 2025</span>
                        <span class="text-pink-500 text-xs font-black uppercase tracking-wider">Read More →</span>
                    </div>
                </div>
            </div>

            
            <div @click="openBlog({
                    image: 'https://images.unsplash.com/photo-1562976540-1502c2145186?w=900&auto=format&fit=crop&q=80',
                    badge: 'Guide', badgeColor: 'text-blue-500 bg-blue-500/10',
                    title: 'RAM Upgrade Guide — How Much Do You Really Need?',
                    date: 'Mar 25, 2025', read: '4 min read',
                    content: 'RAM is one of the most impactful and affordable upgrades you can make to any PC or laptop. For everyday use and light gaming, 8GB is the absolute minimum in 2025  though 16GB is now the sweet spot. If you use Adobe Premiere, Photoshop, or run multiple virtual machines, 32GB will serve you much better. For developers running Docker containers or heavy IDEs like IntelliJ, 32-64GB is ideal. When buying RAM, always check your motherboard or laptop manual for supported speeds  faster RAM like DDR5 6000MHz is only beneficial if your CPU supports XMP/EXPO profiles. At TechZone LK, we stock Kingston, Corsair, and G.Skill RAM from 8GB to 64GB kits with professional installation available.'
                })"
                class="bg-white dark:bg-cardbg rounded-3xl border border-gray-200 dark:border-gray-800 overflow-hidden hover:border-blue-500 hover:shadow-[0_0_30px_rgba(59,130,246,0.15)] transition-all duration-300 group cursor-pointer" data-aos="fade-up" data-aos-delay="600">
                <div class="h-52 overflow-hidden bg-zinc-900">
                    <img src="https://images.unsplash.com/photo-1562976540-1502c2145186?w=600&auto=format&fit=crop&q=80"
                         alt="RAM Upgrade" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-90 group-hover:opacity-100">
                </div>
                <div class="p-6">
                    <span class="inline-block bg-blue-500/10 text-blue-500 text-[10px] font-black uppercase tracking-widest px-3 py-1 rounded-full mb-3">Guide</span>
                    <h3 class="text-lg font-black text-gray-900 dark:text-white mb-2 group-hover:text-blue-500 transition-colors leading-snug">RAM Upgrade Guide  How Much Do You Really Need?</h3>
                    <p class="text-gray-500 dark:text-gray-400 text-sm leading-relaxed mb-4">8GB, 16GB, or 32GB? We break down exactly how much RAM you need for gaming, design, and development.</p>
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100 dark:border-gray-800">
                        <span class="text-gray-400 text-xs font-bold">Mar 25, 2025</span>
                        <span class="text-blue-500 text-xs font-black uppercase tracking-wider">Read More →</span>
                    </div>
                </div>
            </div>

        </div>
    </div>

    
    <div x-show="open"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm"
         @click.self="closeBlog()"
         style="display:none;">

        <div x-show="open"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="bg-white dark:bg-cardbg rounded-3xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto border border-gray-200 dark:border-gray-700">

            <div class="relative h-64 overflow-hidden rounded-t-3xl">
                <img :src="blog.image" :alt="blog.title" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                <button @click="closeBlog()"
                        class="absolute top-4 right-4 w-10 h-10 bg-black/50 hover:bg-black/80 text-white rounded-full flex items-center justify-center transition-colors text-lg font-black">
                    ✕
                </button>
                <div class="absolute bottom-4 left-6">
                    <span :class="blog.badgeColor" class="text-[10px] font-black uppercase tracking-widest px-3 py-1 rounded-full" x-text="blog.badge"></span>
                </div>
            </div>

            <div class="p-8">
                <div class="flex items-center gap-4 mb-4">
                    <span class="text-gray-400 text-xs font-bold" x-text="blog.date"></span>
                    <span class="text-gray-300 dark:text-gray-600">•</span>
                    <span class="text-gray-400 text-xs font-bold" x-text="blog.read"></span>
                </div>
                <h2 class="text-2xl font-black text-gray-900 dark:text-white mb-6 leading-tight" x-text="blog.title"></h2>
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed text-sm" x-text="blog.content"></p>
                <div class="mt-8 pt-6 border-t border-gray-100 dark:border-gray-700">
                    <button @click="closeBlog()"
                            class="w-full py-3 rounded-2xl bg-primary hover:bg-secondary text-white font-black transition-colors">
                        Close Article
                    </button>
                </div>
            </div>
        </div>
    </div>

</section>

@endsection