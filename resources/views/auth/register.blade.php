@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12 flex justify-center items-center min-h-[80vh]">
    <div class="w-full max-w-md bg-white dark:bg-[#0b0b14] border border-gray-100 dark:border-gray-800/60 rounded-[2rem] p-8 shadow-xl">
        
        <div class="text-center mb-8">
            <h1 class="text-3xl font-black text-gray-900 dark:text-white mb-2">Create Account</h1>
            <p class="text-gray-500 dark:text-gray-400">Join TechZone LK today!</p>
        </div>

        <form action="{{ url('/register') }}" method="POST" class="space-y-5" id="registerForm" autocomplete="off">
            @csrf
            
            <div>
                <label class="block text-sm font-bold text-gray-700 dark:text-gray-400 mb-2">Full Name</label>
                <div class="relative">
                    <input type="text" name="name" value="{{ old('name') }}" required autocomplete="off" class="w-full bg-gray-50 dark:bg-[#151a20] border @error('name') border-red-500 @else border-gray-200 dark:border-gray-700 @enderror rounded-xl pl-10 pr-4 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-primary transition-colors" placeholder="kasun perera">
                    <i class="fa-solid fa-user absolute left-4 top-3.5 text-gray-400"></i>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 dark:text-gray-400 mb-2">Email Address</label>
                <div class="relative">
                    <input type="email" name="email" value="{{ old('email') }}" required autocomplete="off" class="w-full bg-gray-50 dark:bg-[#151a20] border @error('email') border-red-500 @else border-gray-200 dark:border-gray-700 @enderror rounded-xl pl-10 pr-4 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-primary transition-colors" placeholder="kasun@example.com">
                    <i class="fa-solid fa-envelope absolute left-4 top-3.5 text-gray-400"></i>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 dark:text-gray-400 mb-2">Phone Number</label>
                <div class="relative">
                    <input type="text" name="phone" value="{{ old('phone') }}" required autocomplete="off" class="w-full bg-gray-50 dark:bg-[#151a20] border @error('phone') border-red-500 @else border-gray-200 dark:border-gray-700 @enderror rounded-xl pl-10 pr-4 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-primary transition-colors" placeholder="07XXXXXXXX">
                    <i class="fa-solid fa-phone absolute left-4 top-3.5 text-gray-400"></i>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 dark:text-gray-400 mb-2">Delivery Address</label>
                <div class="relative">
                    <input type="text" name="address" value="{{ old('address') }}" required autocomplete="off" class="w-full bg-gray-50 dark:bg-[#151a20] border @error('address') border-red-500 @else border-gray-200 dark:border-gray-700 @enderror rounded-xl pl-10 pr-4 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-primary transition-colors" placeholder="123, Main Street, Colombo 01">
                    <i class="fa-solid fa-location-dot absolute left-4 top-3.5 text-gray-400"></i>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 dark:text-gray-400 mb-2">Password <span class="text-xs text-gray-500 font-normal">(Min 8 characters)</span></label>
                <div class="relative">
                    <input type="password" id="reg_password" name="password" required minlength="8" autocomplete="new-password" class="w-full bg-gray-50 dark:bg-[#151a20] border @error('password') border-red-500 @else border-gray-200 dark:border-gray-700 @enderror rounded-xl pl-10 pr-12 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-primary transition-colors" placeholder="At least 8 characters">
                    <i class="fa-solid fa-lock absolute left-4 top-3.5 text-gray-400"></i>
                    <button type="button" onclick="togglePassword('reg_password', 'reg_eye')" class="absolute right-4 top-3.5 text-gray-400 hover:text-primary transition-colors focus:outline-none">
                        <i id="reg_eye" class="fa-solid fa-eye"></i>
                    </button>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 dark:text-gray-400 mb-2">Confirm Password</label>
                <div class="relative">
                    <input type="password" id="reg_password_confirmation" name="password_confirmation" required autocomplete="new-password" class="w-full bg-gray-50 dark:bg-[#151a20] border border-gray-200 dark:border-gray-700 rounded-xl pl-10 pr-12 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-primary transition-colors" placeholder="••••••••">
                    <i class="fa-solid fa-lock absolute left-4 top-3.5 text-gray-400"></i>
                    <button type="button" onclick="togglePassword('reg_password_confirmation', 'reg_eye_conf')" class="absolute right-4 top-3.5 text-gray-400 hover:text-primary transition-colors focus:outline-none">
                        <i id="reg_eye_conf" class="fa-solid fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-primary to-secondary text-white py-4 rounded-xl font-bold text-lg hover:shadow-lg hover:shadow-purple-500/30 hover:-translate-y-1 transition-all duration-300">
                Register
            </button>

            <p class="text-center text-gray-500 dark:text-gray-400 text-sm mt-6">
                Already have an account? <a href="{{ url('/login') }}" class="text-primary font-bold hover:underline">Log In</a>
            </p>
        </form>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if ($errors->any())
            // Find the first error message to display
            let errorMsg = "{!! $errors->first() !!}";
            
            Swal.fire({
                icon: 'error',
                title: 'Registration Failed!',
                text: errorMsg,
                confirmButtonColor: '#ef4444', // Red color code as requested
                confirmButtonText: 'Try Again',
                showCloseButton: true,
                background: '#151a20',
                color: '#fff',
                customClass: {
                    popup: 'border border-red-500/30 rounded-[2rem]'
                }
            });
        @endif
    });

    // Toggle Password Visibility
    function togglePassword(inputId, iconId) {
        let input = document.getElementById(inputId);
        let icon = document.getElementById(iconId);
        if (input.type === "password") {
            input.type = "text";
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = "password";
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }
</script>
@endsection
