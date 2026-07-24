@extends('layouts.app')

@section('content')
<section class="py-20 bg-white dark:bg-darkbg min-h-screen">
    <div class="container mx-auto px-4 max-w-6xl">
        
        <div class="text-center mb-16" data-aos="fade-down">
            <h1 class="text-5xl font-black text-gray-900 dark:text-white mb-4">GET IN <span class="text-green-500">TOUCH</span></h1>
            <p class="text-gray-500 max-w-2xl mx-auto">Have a question about a product or need a repair? Send us a message.</p>
        </div>

        <div class="max-w-xl mx-auto flex flex-col gap-6" data-aos="fade-up">
            
            <div class="bg-gray-50 dark:bg-cardbg p-10 rounded-[2rem] border border-gray-200 dark:border-gray-800 flex flex-col items-center justify-center gap-4 hover:border-primary transition-colors text-center shadow-xl">
                <div class="w-20 h-20 bg-primary/10 rounded-full flex items-center justify-center text-primary text-3xl mb-2">
                    <i class="fa-solid fa-phone"></i>
                </div>
                <h4 class="text-gray-900 dark:text-white font-black text-2xl mb-1">Call Us Directly</h4>
                <p class="text-gray-500 text-lg mb-4">We are available from 9 AM to 6 PM, everyday.</p>
                
                <a href="tel:+94762029938" class="text-4xl font-black text-primary hover:text-purple-600 transition-colors tracking-wider">
                    +94 76 202 9938
                </a>
            </div>

        </div>
    </div>
</section>
@endsection