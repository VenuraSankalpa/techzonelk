@extends('layouts.app')
@section('content')
<section class="py-20 bg-white dark:bg-darkbg min-h-screen">
    <div class="container mx-auto px-4">

        <div class="text-center mb-16" data-aos="fade-down">
            <h1 class="text-5xl font-black text-gray-900 dark:text-white mb-4">OUR <span class="text-cyan-500">SERVICES</span></h1>
            <p class="text-gray-700 dark:text-gray-300 max-w-2xl mx-auto font-medium">More than just a store. We offer premium services to keep your gear running flawlessly.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

            
            <div class="bg-gray-50 dark:bg-cardbg rounded-3xl border border-gray-200 dark:border-gray-800 hover:border-primary hover:shadow-[0_0_30px_rgba(168,85,247,0.15)] transition-all duration-300 group overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                <div class="h-52 overflow-hidden bg-zinc-900">
                    <img src="https://images.unsplash.com/photo-1593640495253-23196b27a87f?w=600&auto=format&fit=crop&q=80"
                         alt="Custom PC Build"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-90 group-hover:opacity-100">
                </div>
                <div class="p-8">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3 group-hover:text-primary transition-colors">Custom PC Builds</h3>
                    <p class="text-gray-700 dark:text-gray-300 text-sm leading-relaxed font-medium">Tell us your budget and requirements. Our experts will build the ultimate gaming or workstation PC just for you.</p>
                </div>
            </div>

            
            <div class="bg-gray-50 dark:bg-cardbg rounded-3xl border border-gray-200 dark:border-cyan-500 hover:border-cyan-500 hover:shadow-[0_0_30px_rgba(6,182,212,0.15)] transition-all duration-300 group relative overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                <div class="absolute top-0 right-0 bg-cyan-500 text-white text-[10px] font-bold px-3 py-1 rounded-bl-xl uppercase tracking-wider z-10 shadow-md">Top Rated</div>
                <div class="h-52 overflow-hidden bg-zinc-900">
                    <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?w=600&auto=format&fit=crop&q=80"
                         alt="PC Repair Service"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-90 group-hover:opacity-100">
                </div>
                <div class="p-8">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3 group-hover:text-cyan-500 transition-colors">Expert PC & Laptop Repairs</h3>
                    <p class="text-gray-700 dark:text-gray-300 text-sm leading-relaxed font-medium">Is your computer dead, overheating, or slow? We provide professional hardware repairs, part replacements, and thermal paste repasting.</p>
                </div>
            </div>

            
            <div class="bg-gray-50 dark:bg-cardbg rounded-3xl border border-gray-200 dark:border-gray-800 hover:border-orange-500 hover:shadow-[0_0_30px_rgba(249,115,22,0.15)] transition-all duration-300 group overflow-hidden" data-aos="fade-up" data-aos-delay="300">
                <div class="h-52 overflow-hidden bg-zinc-900">
                    <img src="https://images.unsplash.com/photo-1587202372616-b43abea06c2a?w=600&auto=format&fit=crop&q=80"
                         alt="Hardware Upgrade"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-90 group-hover:opacity-100">
                </div>
                <div class="p-8">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3 group-hover:text-orange-500 transition-colors">Hardware Upgrades</h3>
                    <p class="text-gray-700 dark:text-gray-300 text-sm leading-relaxed font-medium">Boost your FPS. We safely install new RAM, Graphics Cards, SSDs, and Power Supplies into your existing system.</p>
                </div>
            </div>

            
            <div class="bg-gray-50 dark:bg-cardbg rounded-3xl border border-gray-200 dark:border-gray-800 hover:border-blue-500 hover:shadow-[0_0_30px_rgba(59,130,246,0.15)] transition-all duration-300 group overflow-hidden" data-aos="fade-up" data-aos-delay="400">
                <div class="h-52 overflow-hidden bg-zinc-900">
                    <img src="https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=600&auto=format&fit=crop&q=80"
                         alt="Laptop Selling"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-90 group-hover:opacity-100">
                </div>
                <div class="p-8">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3 group-hover:text-blue-500 transition-colors">Laptop Sales</h3>
                    <p class="text-gray-700 dark:text-gray-300 text-sm leading-relaxed font-medium">Browse our wide range of brand-new and certified refurbished laptops. Best prices guaranteed for gaming, business, and student use.</p>
                </div>
            </div>

            
            <div class="bg-gray-50 dark:bg-cardbg rounded-3xl border border-gray-200 dark:border-gray-800 hover:border-green-500 hover:shadow-[0_0_30px_rgba(34,197,94,0.15)] transition-all duration-300 group overflow-hidden" data-aos="fade-up" data-aos-delay="500">
                <div class="h-52 overflow-hidden bg-zinc-900">
                    <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=600&auto=format&fit=crop&q=80"
                         alt="Phone Selling"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-90 group-hover:opacity-100">
                </div>
                <div class="p-8">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3 group-hover:text-green-500 transition-colors">Phone Sales</h3>
                    <p class="text-gray-700 dark:text-gray-300 text-sm leading-relaxed font-medium">Get the latest smartphones at unbeatable prices. We stock all major brands including Apple, Samsung, and more with warranty included.</p>
                </div>
            </div>

            
            <div class="bg-gray-50 dark:bg-cardbg rounded-3xl border border-gray-200 dark:border-gray-800 hover:border-pink-500 hover:shadow-[0_0_30px_rgba(236,72,153,0.15)] transition-all duration-300 group overflow-hidden" data-aos="fade-up" data-aos-delay="600">
                <div class="h-52 overflow-hidden bg-zinc-900">
                    <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600&auto=format&fit=crop&q=80"
                         alt="Headphones and Cables"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-90 group-hover:opacity-100">
                </div>
                <div class="p-8">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3 group-hover:text-pink-500 transition-colors">Headphones & Cables</h3>
                    <p class="text-gray-700 dark:text-gray-300 text-sm leading-relaxed font-medium">From premium audiophile headphones to high-speed cables and adapters we carry everything you need to stay connected and sound great.</p>
                </div>
            </div>

        </div>

        </div>

        
        <div class="mt-16 max-w-4xl mx-auto flex flex-col gap-6" data-aos="fade-up">

            <div class="border-l-4 border-primary pl-5 rounded-r-xl bg-primary/5 py-4 pr-4">
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                    Every service at TechZone LK is delivered by certified technicians with years of hands-on experience in hardware, software, and system optimization. We use only genuine parts and industry-standard tools to ensure your device receives the highest quality care, giving you peace of mind with every repair and upgrade.
                </p>
            </div>

            <div class="border-l-4 border-pink-500 pl-5 rounded-r-xl bg-pink-500/5 py-4 pr-4">
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                    We understand that your time is valuable, which is why we offer fast turnaround times and transparent pricing with no hidden charges. Whether you walk in for a quick repair or schedule a custom build consultation, our team is dedicated to completing your service efficiently and keeping you informed every step of the way.
                </p>
            </div>

            <div class="border-l-4 border-violet-600 pl-5 rounded-r-xl bg-violet-600/5 py-4 pr-4">
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                    At TechZone LK, our commitment does not end when the service is complete. We provide after-service support and warranty coverage on all repairs and installations, ensuring that you always have a trusted partner to turn to whenever you need technical assistance or advice for your devices.
                </p>
            </div>

        </div>

    </div>
</section>


    </div>
</section>
@endsection