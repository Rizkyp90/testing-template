<nav class="fixed w-full z-[100] bg-white/80 backdrop-blur-md border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
        
        <a href="#home" class="flex items-center">
            <img src="http://kulinerkreasindoinovasi.id/wp-content/uploads/2025/12/android-chrome-192x192-1.png" alt="Logo Excellent" class="h-12 w-auto object-contain">
        </a>

        <div class="hidden md:flex space-x-8 font-bold text-[11px] uppercase tracking-[0.2em] text-slate-700">
            <a href="#home" class="hover:text-[#FE026B] transition-colors">Home</a>
            <a href="#about" class="hover:text-[#FE026B] transition-colors">Produk</a>
            <a href="#varian" class="hover:text-[#FE026B] transition-colors">Menu</a>
            <a href="#kemitraan" class="hover:text-[#FE026B] transition-colors">Kemitraan</a>
            <a href="#contact" class="hover:text-[#FE026B] transition-colors">Kontak</a>
        </div>

        <div class="flex items-center gap-4">
            <a href="#contact" class="hidden md:block bg-[#FE026B] text-white px-7 py-3 rounded-full hover:bg-slate-900 transition-all duration-300 shadow-lg shadow-pink-200 text-[11px] font-black uppercase tracking-widest">
                Contact Us
            </a>

            <button id="menu-toggle" class="md:hidden text-slate-800 focus:outline-none p-2">
                <svg id="menu-icon" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100 shadow-xl overflow-hidden transition-all duration-300">
        <div class="flex flex-col p-6 space-y-5 font-bold text-xs uppercase tracking-widest text-slate-700">
            <a href="#home" class="mobile-link hover:text-[#FE026B]">Home</a>
            <a href="#about" class="mobile-link hover:text-[#FE026B]">Produk</a>
            <a href="#varian" class="mobile-link hover:text-[#FE026B]">Menu</a>
            <a href="#kemitraan" class="mobile-link hover:text-[#FE026B]">Kemitraan</a>
            <a href="#contact" class="mobile-link hover:text-[#FE026B]">Kontak</a>
        </div>
    </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.getElementById('menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const menuIcon = document.getElementById('menu-icon');
    const mobileLinks = document.querySelectorAll('.mobile-link');

    // Fungsi Toggle Menu
    menuToggle.addEventListener('click', () => {
        const isHidden = mobileMenu.classList.contains('hidden');
        
        if (isHidden) {
            mobileMenu.classList.remove('hidden');
            // Ganti icon ke 'X'
            menuIcon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path>`;
        } else {
            mobileMenu.classList.add('hidden');
            // Ganti icon kembali ke 'Hamburger'
            menuIcon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"></path>`;
        }
    });

    // Tutup menu saat link diklik (opsional)
    mobileLinks.forEach(link => {
        link.addEventListener('click', () => {
            mobileMenu.classList.add('hidden');
            menuIcon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"></path>`;
        });
    });
});
</script>