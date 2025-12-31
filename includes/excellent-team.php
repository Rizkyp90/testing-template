<section id="team" class="py-24 bg-slate-50 overflow-hidden relative">
    <div class="absolute top-0 left-0 w-96 h-96 bg-[#FE026B]/5 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 relative z-10">
        
        <div class="text-center mb-16">
            <span class="text-[#FE026B] font-bold tracking-[0.4em] uppercase text-xs mb-3 block">Our Professionals</span>
            <h2 class="text-4xl md:text-5xl font-black text-slate-900 leading-none uppercase tracking-tighter">
                The Excellent <span class="text-[#FE026B]">Team</span>
            </h2>
            <div class="w-20 h-2 bg-[#FE026B] mx-auto mt-6 rounded-full"></div>
        </div>

        <div class="relative px-4 md:px-16">
            
            <button class="team-prev-btn absolute left-0 top-1/2 -translate-y-1/2 z-20 bg-white/90 backdrop-blur hover:bg-[#FE026B] hover:text-white text-slate-900 w-12 h-12 rounded-full flex items-center justify-center shadow-xl transition-all duration-300 border border-slate-100 group">
                <i class="fa-solid fa-chevron-left text-sm"></i>
            </button>

            <button class="team-next-btn absolute right-0 top-1/2 -translate-y-1/2 z-20 bg-white/90 backdrop-blur hover:bg-[#FE026B] hover:text-white text-slate-900 w-12 h-12 rounded-full flex items-center justify-center shadow-xl transition-all duration-300 border border-slate-100 group">
                <i class="fa-solid fa-chevron-right text-sm"></i>
            </button>

            <div class="swiper teamSwiperInstance">
                <div class="swiper-wrapper">
                    <?php
                    $teams = [
                        ['name' => 'Andi Wijaya', 'role' => 'Founder & CEO', 'img' => 'https://i.pravatar.cc/600?img=68'],
                        ['name' => 'Siska Putri', 'role' => 'Marketing Expert', 'img' => 'https://i.pravatar.cc/600?img=45'],
                        ['name' => 'Chef Rian', 'role' => 'Product Development', 'img' => 'https://i.pravatar.cc/600?img=12'],
                        ['name' => 'Budi Santoso', 'role' => 'Business Consultant', 'img' => 'https://i.pravatar.cc/600?img=11'],
                        ['name' => 'Linda Amara', 'role' => 'Quality Control', 'img' => 'https://i.pravatar.cc/600?img=32'],
                    ];

                    foreach($teams as $member): ?>
                    <div class="swiper-slide group py-4">
                        <div class="relative aspect-[4/5] overflow-hidden rounded-[3rem] shadow-2xl bg-slate-200 border-[6px] border-white transition-all duration-500 hover:shadow-pink-100 hover:-translate-y-2">
                            <img src="<?php echo $member['img']; ?>" 
                                 alt="<?php echo $member['name']; ?>" 
                                 class="w-full h-full object-cover transition duration-700 group-hover:scale-110">
                            
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent opacity-90 transition-opacity"></div>
                            
                            <div class="absolute bottom-0 left-0 w-full p-8 transform transition duration-500">
                                <h3 class="text-xl md:text-2xl font-black text-white mb-2 uppercase tracking-tight leading-none"><?php echo $member['name']; ?></h3>
                                <div class="w-8 h-1 bg-[#FE026B] mb-3 rounded-full group-hover:w-16 transition-all duration-500"></div>
                                <p class="text-[#FE026B] text-[10px] font-black uppercase tracking-[0.2em]"><?php echo $member['role']; ?></p>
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
    var swiperTeam = new Swiper(".teamSwiperInstance", {
        slidesPerView: 1,
        spaceBetween: 25,
        loop: true,
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
        },
        navigation: {
            nextEl: ".team-next-btn",
            prevEl: ".team-prev-btn",
        },
        breakpoints: {
            640: { slidesPerView: 2 },
            1024: { slidesPerView: 3 }, 
        },
    });
});
</script>