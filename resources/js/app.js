
const themeToggleBtn = document.getElementById('theme-toggle');
const htmlTag = document.documentElement;

if (localStorage.getItem('theme') === 'light') {
    htmlTag.classList.remove('dark');
} else {
    htmlTag.classList.add('dark'); 
}

if (themeToggleBtn) {
    themeToggleBtn.addEventListener('click', () => {
        htmlTag.classList.toggle('dark');
        if (htmlTag.classList.contains('dark')) {
            localStorage.setItem('theme', 'dark');
        } else {
            localStorage.setItem('theme', 'light');
        }
    });
}

// --- 2. Swiper Slider Logic ---
if(typeof Swiper !== 'undefined') {
    new Swiper('.categorySwiper', {
        slidesPerView: 1,
        spaceBetween: 20,
        loop: true,
        autoplay: { delay: 3000, disableOnInteraction: false },
        breakpoints: { 768: { slidesPerView: 2 }, 1024: { slidesPerView: 3 } }
    });
}


window.openLoginModal = () => {
    const modal = document.getElementById('authModal');
    if(modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex'); // Yellow line fix
        document.getElementById('loginFormSection').classList.remove('hidden');
        document.getElementById('registerFormSection').classList.add('hidden');
    }
}
