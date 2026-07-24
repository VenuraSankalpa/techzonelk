@extends('layouts.app')

@section('content')
<section class="py-20 bg-white dark:bg-darkbg">
    <div class="container mx-auto px-4">
        
        <div class="text-center mb-16" data-aos="fade-up">
            <h1 class="text-5xl font-black text-gray-900 dark:text-white mb-4">ABOUT <span class="text-primary">US</span></h1>
            <p class="text-gray-500 max-w-2xl mx-auto">We are Sri Lanka's premium destination for gamers and tech enthusiasts.</p>
        </div>

        <div class="grid lg:grid-cols-2 gap-12 items-center">

            
            <div class="relative group" data-aos="fade-right">
                <div class="absolute inset-0 bg-primary/20 blur-2xl rounded-full scale-105 group-hover:bg-primary/40 transition-all duration-500"></div>
                <img src="https://images.unsplash.com/photo-1542751371-adc38448a05e?q=80&w=800" class="relative rounded-3xl shadow-2xl border border-gray-800 w-full h-[600px] object-cover" alt="About Us">
            </div>
            
            
            <div data-aos="fade-left">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-6">Empowering<span class="text-primary"> Students, Creators & Gamers</span></h2>
                <p class="text-gray-600 dark:text-gray-300 mb-6 leading-relaxed">
                    TechZone LK is a trusted technology destination for university students across Sri Lanka, providing high-quality laptops, accessories, and digital tools that support learning, research, and project development. Whether students are working on assignments, attending online lectures, or developing software applications, our products are designed to enhance productivity and academic success.
                </p>
                <p class="text-gray-600 dark:text-gray-300 mb-6 leading-relaxed">
                    For designers and creative professionals, TechZone LK offers powerful devices and accessories that help bring ideas to life. From graphic design and video editing to UI/UX design and digital content creation, our carefully selected technology solutions deliver the performance, reliability, and efficiency needed for creative work.
                </p>
                <p class="text-gray-600 dark:text-gray-300 mb-6 leading-relaxed">
                    Gaming enthusiasts can explore a wide range of premium gaming products, including high-performance PCs, gaming laptops, mechanical keyboards, gaming mice, headsets, and accessories from leading global brands. Whether you are a competitive esports player or a casual gamer, TechZone LK provides the latest gaming technology to elevate your experience.
                </p>
                
                <div class="grid grid-cols-2 gap-6 mt-8">

                    
                    <div class="relative p-6 rounded-2xl text-center border border-primary/50 bg-gradient-to-br from-primary/10 to-primary/5 hover:border-primary hover:from-primary/20 hover:to-primary/10 transition-all duration-300 group overflow-hidden">
                        <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300" style="background: radial-gradient(circle at center, rgba(168,85,247,0.15), transparent 70%);"></div>
                        <h3 class="text-4xl font-black text-primary mb-2 relative z-10">5+</h3>
                        <p class="text-gray-500 dark:text-gray-400 font-bold text-sm uppercase tracking-wider relative z-10">Years Experience</p>
                    </div>

                    
                    <div class="relative p-6 rounded-2xl text-center border border-primary/50 bg-gradient-to-br from-primary/10 to-primary/5 hover:border-primary hover:from-primary/20 hover:to-primary/10 transition-all duration-300 group overflow-hidden">
                        <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300" style="background: radial-gradient(circle at center, rgba(168,85,247,0.15), transparent 70%);"></div>
                        <h3 class="text-4xl font-black text-primary mb-2 relative z-10">10k+</h3>
                        <p class="text-gray-500 dark:text-gray-400 font-bold text-sm uppercase tracking-wider relative z-10">Happy Gamers</p>
                    </div>

                </div>
            </div>
        </div>

     
<div class="mt-20 max-w-4xl mx-auto" data-aos="fade-up">
    <div class="bg-gray-50 dark:bg-cardbg rounded-3xl border border-gray-200 dark:border-gray-800 p-10 flex flex-col gap-6">

        
        <div class="border-l-4 border-primary pl-5 rounded-r-xl bg-primary/5 py-4 pr-4">
            <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                Our team consists of passionate technology experts who are committed to delivering the best products and services to our customers. We continuously evaluate the latest innovations from leading global brands to ensure that our catalog remains up to date with current market trends and customer demands.
            </p>
        </div>

        
        <div class="border-l-4 border-pink-500 pl-5 rounded-r-xl bg-pink-500/5 py-4 pr-4">
            <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                We offer a seamless and secure online shopping experience with fast delivery options across Sri Lanka. Our customer support team is always available to assist you before, during, and after your purchase, ensuring complete satisfaction with every order placed through TechZone LK.
            </p>
        </div>

        
        <div class="border-l-4 border-violet-600 pl-5 rounded-r-xl bg-violet-600/5 py-4 pr-4">
            <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                Looking ahead, TechZone LK aims to expand its product range and strengthen its community by organizing tech events, workshops, and exclusive deals for students and professionals alike. We are more than just a store — we are a growing tech community built for Sri Lanka's future innovators.
            </p>
        </div>

    </div>
</div>
</section>
@endsection