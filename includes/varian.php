<section id="varian" class="py-16 relative overflow-hidden bg-white text-slate-900">
    <div class="absolute inset-0 z-0 opacity-20 pointer-events-none">
        <img src="https://images.unsplash.com/photo-1559339352-11d035aa65de?auto=format&fit=crop&q=80&w=1920" 
             class="w-full h-full object-cover" 
             alt="background pattern">
    </div>

    <div class="max-w-[90rem] mx-auto px-4 relative z-10"> 
        <div class="text-center mb-8">
            <span class="text-[#FE026B] font-bold tracking-[0.3em] uppercase text-xs mb-2 block">Premium Selection</span>
            <h2 class="text-4xl md:text-5xl font-black tracking-tighter uppercase text-slate-900 leading-none">
                Varian <span class="text-[#FE026B]">Menu</span>
            </h2>
            <div class="w-20 h-1.5 bg-[#FE026B] mx-auto mt-4 rounded-full"></div>
        </div>

        <div class="relative px-2 md:px-10">
            <button class="varian-prev absolute left-0 top-1/2 -translate-y-1/2 z-20 bg-white shadow-xl hover:bg-[#FE026B] hover:text-white text-slate-800 w-12 h-12 rounded-full flex items-center justify-center transition-all duration-300 border border-slate-50 -ml-4 md:ml-0">
                <i class="fa-solid fa-chevron-left text-sm"></i>
            </button>

            <button class="varian-next absolute right-0 top-1/2 -translate-y-1/2 z-20 bg-white shadow-xl hover:bg-[#FE026B] hover:text-white text-slate-800 w-12 h-12 rounded-full flex items-center justify-center transition-all duration-300 border border-slate-50 -mr-4 md:mr-0">
                <i class="fa-solid fa-chevron-right text-sm"></i>
            </button>

            <div class="swiper varianSwiper">
                <div class="swiper-wrapper">
                    <?php
                    $menus = [
                        ['name' => 'Taro Delight', 'img' => 'https://images.unsplash.com/photo-1577805947697-89e18249d767?w=600'],
                        ['name' => 'Choco Melt', 'img' => 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?w=600'],
                        ['name' => 'Matcha Latte', 'img' => 'https://images.unsplash.com/photo-1515823064-d6e0c04616a7?w=600'],
                        ['name' => 'Velvet Cream', 'img' => 'https://images.unsplash.com/photo-1594631252845-29fc4cc8cde9?w=600'],
                        ['name' => 'Coffee Brown', 'img' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=600'],
                        ['name' => 'Fruity Berry', 'img' => 'https://images.unsplash.com/photo-1570733117311-d990c7816c47?w=600'],
                    ];
                    foreach($menus as $m): ?>
                    <div class="swiper-slide group py-4"> 
                        <div class="relative h-[400px] rounded-[2.5rem] overflow-hidden shadow-[0_20px_40px_rgba(0,0,0,0.1)] border border-slate-50 mx-2 bg-white transition-transform duration-500 group-hover:-translate-y-2">
                            <img src="<?php echo $m['img']; ?>" 
                                 alt="<?php echo $m['name']; ?>" 
                                 class="w-full h-full object-cover transition duration-700 group-hover:scale-110">
                            
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/10 to-transparent opacity-90"></div>
                            
                            <div class="absolute bottom-0 left-0 w-full p-8">
                                <h3 class="text-xl font-black text-white uppercase tracking-tight leading-tight"><?php echo $m['name']; ?></h3>
                                <div class="w-10 h-1.5 bg-[#FE026B] mt-3 transition-all duration-500 group-hover:w-20 rounded-full"></div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var swiperVarian = new Swiper(".varianSwiper", {
        slidesPerView: 1,
        spaceBetween: 10,
        loop: true,
        autoplay: {
            delay: 3500,
            disableOnInteraction: false,
        },
        navigation: {
            nextEl: ".varian-next",
            prevEl: ".varian-prev",
        },
        breakpoints: {
            480: { slidesPerView: 2, spaceBetween: 15 },
            768: { slidesPerView: 3, spaceBetween: 20 }, 
            1280: { slidesPerView: 4, spaceBetween: 25 },
            1536: { slidesPerView: 5, spaceBetween: 30 }
        },
    });
});
</script>