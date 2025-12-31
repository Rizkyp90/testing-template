<section id="kemitraan" class="py-0 overflow-hidden bg-white">
    
    <div class="relative max-w-7xl mx-auto px-4 pt-24 pb-16 text-center">
        <div class="absolute inset-0 opacity-[0.03] pointer-events-none -z-10">
            <img src="https://www.transparenttextures.com/patterns/cubes.png" alt="pattern">
        </div>
        <span class="text-[#FE026B] font-bold tracking-[0.3em] uppercase text-xs mb-3 block">Business Opportunity</span>
        <h2 class="text-4xl md:text-5xl font-black text-slate-900 uppercase tracking-tighter leading-none">
            Pilihan <span class="text-[#FE026B]">Paket Kemitraan</span>
        </h2>
        <div class="w-24 h-2 bg-[#FE026B] mx-auto mt-6 rounded-full"></div>
        <p class="text-slate-500 mt-6 text-lg font-medium max-w-2xl mx-auto">Pilih paket yang sesuai dengan budget dan rencana lokasi bisnis Anda untuk sukses bersama kami.</p>
    </div>

    <div class="w-full flex flex-col gap-0">

        <div class="grid lg:grid-cols-2 lg:min-h-[90vh] items-stretch border-t border-slate-100">
            <div class="relative bg-gradient-to-br from-[#FE026B] via-[#FF1E85] to-[#D40259] flex items-center justify-center p-12 lg:p-16 overflow-hidden min-h-[450px]">
                <div class="absolute inset-0 flex items-center justify-center opacity-20 select-none pointer-events-none">
                    <span class="text-[15vw] font-black text-white leading-none uppercase">GOLD</span>
                </div>
                <div class="absolute top-8 left-8 lg:top-10 lg:left-10 z-20">
                    <div class="bg-white text-[#FE026B] px-6 py-3 rounded-2xl shadow-2xl transform -rotate-2 border-b-4 border-yellow-400">
                        <span class="text-2xl lg:text-3xl font-black uppercase tracking-tighter leading-none block">Paket Gold</span>
                    </div>
                </div>
                <img src="https://via.placeholder.com/800x800?text=Gambar+Booth+Gold" alt="Paket Gold" class="relative z-10 drop-shadow-[0_35px_35px_rgba(0,0,0,0.4)] hover:scale-105 transition-transform duration-700 max-h-[70vh] w-auto object-contain">
            </div>

            <div class="bg-white flex flex-col justify-center p-8 md:p-14 lg:p-20 h-full relative">
                <div class="flex flex-wrap gap-2 mb-8">
                    <span class="bg-[#FE026B] text-white px-4 py-2 rounded-xl font-black uppercase text-[10px] tracking-widest animate-pulse">Desember Special</span>
                    <span class="bg-yellow-400 text-slate-900 px-4 py-2 rounded-xl font-black uppercase text-[10px] flex items-center shadow-sm"><i class="fa-solid fa-fire mr-1.5"></i> Hemat 1.1 Juta</span>
                </div>
                
                <div class="mb-10">
                    <p class="text-slate-400 text-sm mb-2 uppercase tracking-widest font-bold">Harga Normal: <span class="line-through decoration-[#FE026B] decoration-2 italic">Rp 7.000.000</span></p>
                    <div class="flex items-baseline gap-3 leading-none">
                        <span class="text-7xl md:text-8xl lg:text-9xl font-black text-slate-900 tracking-tighter">Rp 5.9</span>
                        <span class="text-3xl md:text-4xl font-black text-[#FE026B] uppercase">Juta</span>
                    </div>
                </div>

                <div class="mb-10 relative">
                    <div class="flex justify-between items-center mb-5">
                        <h4 class="font-black uppercase tracking-widest text-xs border-l-4 border-[#FE026B] pl-4 text-slate-900">Apa yang Anda dapatkan:</h4>
                        <div class="flex gap-2">
                            <button class="btn-prev-gold w-9 h-9 rounded-full bg-slate-100 flex items-center justify-center text-slate-800 hover:bg-[#FE026B] hover:text-white transition shadow-sm"><i class="fa-solid fa-chevron-left text-xs"></i></button>
                            <button class="btn-next-gold w-9 h-9 rounded-full bg-slate-100 flex items-center justify-center text-slate-800 hover:bg-[#FE026B] hover:text-white transition shadow-sm"><i class="fa-solid fa-chevron-right text-xs"></i></button>
                        </div>
                    </div>
                    <div class="swiper itemSwiperGold rounded-[2rem]">
                        <div class="swiper-wrapper">
                            <?php 
                            $items_gold = [
                                ['name' => 'Booth Exclusive', 'img' => 'https://via.placeholder.com/150?text=Booth'],
                                ['name' => 'Kompor & Wajan', 'img' => 'https://via.placeholder.com/150?text=Peralatan'],
                                ['name' => 'Bahan Baku', 'img' => 'https://via.placeholder.com/150?text=Bahan'],
                                ['name' => 'X-Banner', 'img' => 'https://via.placeholder.com/150?text=Banner'],
                                ['name' => 'Seragam Kerja', 'img' => 'https://via.placeholder.com/150?text=Seragam']
                            ];
                            foreach($items_gold as $item): ?>
                            <div class="swiper-slide bg-slate-50 p-4 rounded-3xl border border-slate-100 text-center transition-all hover:border-[#FE026B]/30 hover:shadow-lg group">
                                <img src="<?= $item['img']; ?>" class="w-12 h-12 mx-auto mb-3 object-contain group-hover:scale-110 transition-transform">
                                <p class="text-[9px] font-black uppercase text-slate-700 leading-tight"><?= $item['name']; ?></p>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-6 mb-10 border-t border-slate-100 pt-8">
                    <div class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-green-500"></i><span class="text-[10px] font-black text-slate-600 uppercase">Tanpa Bagi Hasil</span></div>
                    <div class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-green-500"></i><span class="text-[10px] font-black text-slate-600 uppercase">Hak Milik Selamanya</span></div>
                </div>

                <a href="https://wa.me/62812345678" class="group relative bg-slate-900 text-white text-center py-6 rounded-2xl font-black text-lg hover:bg-[#FE026B] transition-all duration-300 shadow-2xl uppercase tracking-widest overflow-hidden">
                    <div class="flex items-center justify-center gap-3 relative z-10"><i class="fa-brands fa-whatsapp text-2xl"></i>Ambil Paket Gold</div>
                </a>
            </div>
        </div>

        <div class="grid lg:grid-cols-2 lg:min-h-[90vh] items-stretch">
            <div class="bg-white flex flex-col justify-center p-8 md:p-14 lg:p-20 h-full order-2 lg:order-1 relative">
                <div class="flex flex-wrap gap-2 mb-8">
                    <span class="bg-[#FE026B] text-white px-4 py-2 rounded-xl font-black uppercase text-[10px] tracking-widest shadow-lg">The Best Choice</span>
                    <span class="bg-green-500 text-white px-4 py-2 rounded-xl font-black uppercase text-[10px] flex items-center shadow-sm"><i class="fa-solid fa-bolt mr-1.5"></i> Paling Diminati</span>
                </div>
                
                <div class="mb-10">
                    <p class="text-slate-400 text-sm mb-2 uppercase tracking-widest font-bold">Harga Normal: <span class="line-through decoration-[#FE026B] decoration-2 italic">Rp 12.000.000</span></p>
                    <div class="flex items-baseline gap-3 leading-none">
                        <span class="text-7xl md:text-8xl lg:text-9xl font-black text-slate-900 tracking-tighter">Rp 9.5</span>
                        <span class="text-3xl md:text-4xl font-black text-[#FE026B] uppercase">Juta</span>
                    </div>
                </div>

                <div class="mb-10 relative">
                    <div class="flex justify-between items-center mb-5">
                        <h4 class="font-black uppercase tracking-widest text-xs border-l-4 border-[#FE026B] pl-4 text-slate-900">Kelengkapan Tenda:</h4>
                        <div class="flex gap-2">
                            <button class="btn-prev-tenda w-9 h-9 rounded-full bg-slate-100 flex items-center justify-center text-slate-800 hover:bg-[#FE026B] hover:text-white transition shadow-sm"><i class="fa-solid fa-chevron-left text-xs"></i></button>
                            <button class="btn-next-tenda w-9 h-9 rounded-full bg-slate-100 flex items-center justify-center text-slate-800 hover:bg-[#FE026B] hover:text-white transition shadow-sm"><i class="fa-solid fa-chevron-right text-xs"></i></button>
                        </div>
                    </div>
                    <div class="swiper itemSwiperTenda rounded-[2rem]">
                        <div class="swiper-wrapper">
                            <?php 
                            $items_tenda = [
                                ['name' => 'Tenda 2x2 Meter', 'img' => 'https://via.placeholder.com/150?text=Tenda'],
                                ['name' => 'Meja Lipat Pro', 'img' => 'https://via.placeholder.com/150?text=Meja'],
                                ['name' => 'Peralatan Masak', 'img' => 'https://via.placeholder.com/150?text=Masak'],
                                ['name' => 'Bahan Baku', 'img' => 'https://via.placeholder.com/150?text=Bahan'],
                                ['name' => 'Instalasi Lampu', 'img' => 'https://via.placeholder.com/150?text=Listrik']
                            ];
                            foreach($items_tenda as $item): ?>
                            <div class="swiper-slide bg-slate-50 p-4 rounded-3xl border border-slate-100 text-center transition-all hover:border-[#FE026B]/30 hover:shadow-lg group">
                                <img src="<?= $item['img']; ?>" class="w-12 h-12 mx-auto mb-3 object-contain group-hover:scale-110 transition-transform">
                                <p class="text-[9px] font-black uppercase text-slate-700 leading-tight"><?= $item['name']; ?></p>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-6 mb-10 border-t border-slate-100 pt-8">
                    <div class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-green-500"></i><span class="text-[10px] font-black text-slate-600 uppercase">Support Marketing</span></div>
                    <div class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-green-500"></i><span class="text-[10px] font-black text-slate-600 uppercase">Free Konsultasi</span></div>
                </div>

                <a href="https://wa.me/62812345678" class="group relative bg-[#FE026B] text-white text-center py-6 rounded-2xl font-black text-lg hover:brightness-110 transition-all shadow-2xl shadow-pink-200 uppercase tracking-widest overflow-hidden">
                    <div class="flex items-center justify-center gap-3 relative z-10"><i class="fa-brands fa-whatsapp text-2xl"></i>Ambil Paket Tenda</div>
                </a>
            </div>

            <div class="relative bg-gradient-to-tr from-slate-900 via-slate-800 to-slate-900 flex items-center justify-center p-12 lg:p-16 overflow-hidden min-h-[450px] order-1 lg:order-2">
                <div class="absolute inset-0 opacity-10 flex items-center justify-center">
                    <span class="text-[15vw] font-black text-[#FE026B] leading-none uppercase">TENDA</span>
                </div>
                <div class="absolute top-8 left-8 lg:top-10 lg:left-10 z-20">
                    <div class="bg-[#FE026B] text-white px-6 py-3 rounded-2xl shadow-2xl transform rotate-2 border-b-4 border-white">
                        <span class="text-2xl lg:text-3xl font-black uppercase tracking-tighter leading-none block">Paket Tenda</span>
                    </div>
                </div>
                <img src="https://via.placeholder.com/800x800?text=Gambar+Tenda+Utama" alt="Paket Tenda" class="relative z-10 drop-shadow-[0_35px_35px_rgba(254,2,107,0.3)] hover:scale-105 transition-transform duration-700 max-h-[70vh] w-auto object-contain">
            </div>
        </div>

    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var swiperOptions = {
        slidesPerView: 2.2,
        spaceBetween: 15,
        loop: true,
        autoplay: { delay: 3500, disableOnInteraction: false },
        breakpoints: {
            640: { slidesPerView: 3.2 },
            1024: { slidesPerView: 4.2 }
        }
    };

    var swiperGold = new Swiper(".itemSwiperGold", {
        ...swiperOptions,
        navigation: { nextEl: ".btn-next-gold", prevEl: ".btn-prev-gold" },
    });

    var swiperTenda = new Swiper(".itemSwiperTenda", {
        ...swiperOptions,
        autoplay: { delay: 4500, disableOnInteraction: false },
        navigation: { nextEl: ".btn-next-tenda", prevEl: ".btn-prev-tenda" },
    });
});
</script>