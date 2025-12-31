<section id="home" class="hero-full h-screen flex items-center justify-center text-center px-4 relative overflow-hidden bg-slate-950">
    <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-[#FE026B] rounded-full blur-[150px] opacity-20 pointer-events-none"></div>
    <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-purple-600 rounded-full blur-[150px] opacity-10 pointer-events-none"></div>

    <div class="max-w-4xl relative z-10">
        <span class="text-[#FE026B] font-bold tracking-[0.4em] uppercase text-xs md:text-sm mb-6 block animate-fade-in">
            ✨ Premium Quality Selection
        </span>
        
        <h1 class="text-5xl md:text-8xl font-black text-white mb-8 leading-[0.9] uppercase tracking-tighter">
            Mulai Bisnis <br>
            <span class="text-[#FE026B] drop-shadow-[0_0_20px_rgba(254,2,107,0.3)]">Tanpa Batas</span>
        </h1>
        
        <p class="text-lg md:text-xl text-white/80 mb-12 max-w-2xl mx-auto leading-relaxed font-medium">
            Bergabunglah dengan ekosistem bisnis kemitraan paling menguntungkan di tahun <span class="text-white font-bold">2025</span>. Modal kecil, untung maksimal!
        </p>
        
        <div class="flex flex-col md:flex-row gap-5 justify-center items-center">
            <a href="#varian" class="group relative bg-[#FE026B] text-white px-12 py-5 rounded-full font-black text-lg hover:scale-105 transition-all duration-300 shadow-[0_15px_35px_rgba(254,2,107,0.4)] uppercase tracking-widest overflow-hidden">
                <span class="relative z-10">Lihat Menu</span>
                <div class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-300"></div>
            </a>
            
            <a href="#about" class="bg-white/5 backdrop-blur-md border border-white/20 text-white px-12 py-5 rounded-full font-black text-lg hover:bg-white/10 hover:border-white/40 transition-all duration-300 uppercase tracking-widest">
                Tentang Kami
            </a>
        </div>
    </div>
</section>

<style>
@keyframes fade-in {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in {
    animation: fade-in 1s ease-out forwards;
}
</style>