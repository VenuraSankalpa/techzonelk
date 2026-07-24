<div id="authModal" class="fixed inset-0 z-[100] hidden items-center justify-center">
    
    <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" onclick="closeAuthModal()"></div>
    
    
    <div class="relative bg-[#0b0b14] w-full max-w-md mx-4 rounded-2xl shadow-[0_0_40px_rgba(168,85,247,0.2)] border border-gray-800/60 overflow-hidden transform transition-all max-h-[90vh] overflow-y-auto">
        
        <button onclick="closeAuthModal()" class="absolute top-4 right-4 text-gray-400 hover:text-white hover:bg-gray-800 p-2 rounded-full transition z-10">
            <i class="fa-solid fa-xmark text-lg"></i>
        </button>

        
        <div id="loginFormSection" class="p-8">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-white mb-2">Welcome Back</h2>
                <p class="text-gray-400 text-sm">Login to your account to continue</p>
            </div>
            <form>
                <div class="space-y-4">
                    <div class="relative">
                        <i class="fa-regular fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-500"></i>
                        <input type="email" placeholder="Enter Email" class="w-full bg-[#05050a] text-white border border-gray-800 rounded-xl py-3 pl-12 pr-4 focus:outline-none focus:border-primary transition">
                    </div>
                    <div class="relative" x-data="{ show: false }">
                        <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-500"></i>
                        <input :type="show ? 'text' : 'password'" placeholder="Enter Password" class="w-full bg-[#05050a] text-white border border-gray-800 rounded-xl py-3 pl-12 pr-12 focus:outline-none focus:border-primary transition">
                        <button type="button" @click="show = !show" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-primary transition">
                            <i class="fa-regular" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                </div>
                <div class="flex justify-between items-center mt-4 mb-6">
                    <label class="flex items-center text-sm text-gray-400 cursor-pointer">
                        <input type="checkbox" class="mr-2 rounded border-gray-700 text-primary focus:ring-primary bg-darkbg"> Remember me
                    </label>
                    
                </div>
                <button type="button" class="w-full bg-primary hover:bg-secondary text-white font-bold py-3 rounded-xl transition shadow-[0_0_15px_rgba(168,85,247,0.4)] mb-4">
                    Login
                </button>
            </form>
            <p class="text-center text-sm text-gray-400">
                Don't have an account? <button onclick="toggleAuthForm()" class="text-primary hover:text-white font-semibold transition ml-1">Register Now</button>
            </p>
        </div>

        
        <div id="registerFormSection" class="p-8 hidden">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-white mb-2">Create Account</h2>
                <p class="text-gray-400 text-sm">Join TechZone LK today</p>
            </div>
            <form id="registerForm" onsubmit="return validateRegisterForm()">
                <div class="space-y-4">
                    
                    <div class="relative">
                        <i class="fa-regular fa-user absolute left-4 top-1/2 -translate-y-1/2 text-gray-500"></i>
                        <input type="text" name="full_name" placeholder="Full Name" required class="w-full bg-[#05050a] text-white border border-gray-800 rounded-xl py-3 pl-12 pr-4 focus:outline-none focus:border-primary transition">
                    </div>
                    
                    <div class="relative">
                        <i class="fa-regular fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-500"></i>
                        <input type="email" name="email" placeholder="Email Address" required class="w-full bg-[#05050a] text-white border border-gray-800 rounded-xl py-3 pl-12 pr-4 focus:outline-none focus:border-primary transition">
                    </div>
                    
                    <div class="relative">
                        <i class="fa-solid fa-phone absolute left-4 top-1/2 -translate-y-1/2 text-gray-500"></i>
                        <input type="tel" name="phone_number" placeholder="Phone Number" required class="w-full bg-[#05050a] text-white border border-gray-800 rounded-xl py-3 pl-12 pr-4 focus:outline-none focus:border-primary transition">
                    </div>
                    
                    <div class="relative">
                        <i class="fa-solid fa-location-dot absolute left-4 top-1/2 -translate-y-1/2 text-gray-500"></i>
                        <input type="text" name="address" placeholder="Address" required class="w-full bg-[#05050a] text-white border border-gray-800 rounded-xl py-3 pl-12 pr-4 focus:outline-none focus:border-primary transition">
                    </div>
                    
                    <div class="relative" x-data="{ show: false }">
                        <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-500"></i>
                        <input id="regPassword" name="password" :type="show ? 'text' : 'password'" placeholder="Create Password" required class="w-full bg-[#05050a] text-white border border-gray-800 rounded-xl py-3 pl-12 pr-12 focus:outline-none focus:border-primary transition">
                        <button type="button" @click="show = !show" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-primary transition">
                            <i class="fa-regular" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                    
                    <div class="relative" x-data="{ show: false }">
                        <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-500"></i>
                        <input id="regConfirmPassword" name="confirm_password" :type="show ? 'text' : 'password'" placeholder="Confirm Password" required class="w-full bg-[#05050a] text-white border border-gray-800 rounded-xl py-3 pl-12 pr-12 focus:outline-none focus:border-primary transition">
                        <button type="button" @click="show = !show" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-primary transition">
                            <i class="fa-regular" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                    <p id="passwordError" class="text-red-500 text-sm hidden">Passwords do not match!</p>
                </div>
                <button type="submit" class="w-full bg-primary hover:bg-secondary text-white font-bold py-3 rounded-xl transition shadow-[0_0_15px_rgba(168,85,247,0.4)] mt-6 mb-4">
                    Register
                </button>
            </form>
            <p class="text-center text-sm text-gray-400">
                Already have an account? <button onclick="toggleAuthForm()" class="text-primary hover:text-white font-semibold transition ml-1">Login Here</button>
            </p>
        </div>
    </div>
</div>

<script>
function validateRegisterForm() {
    const password = document.getElementById('regPassword').value;
    const confirmPassword = document.getElementById('regConfirmPassword').value;
    const errorEl = document.getElementById('passwordError');

    if (password !== confirmPassword) {
        errorEl.classList.remove('hidden');
        return false; // stop form submission
    }

    errorEl.classList.add('hidden');
    return true; // allow submission
}
</script>