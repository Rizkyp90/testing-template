<section id="testimoni" class="py-24 relative overflow-hidden" style="background-color: #FE026B;">
    <div class="absolute top-0 left-0 w-full h-full opacity-30 pointer-events-none">
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-white rounded-full blur-3xl opacity-20"></div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-yellow-300 rounded-full blur-3xl opacity-20"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 relative z-10">
        <div class="text-center mb-16">
            <span class="text-white/80 font-bold tracking-[0.3em] uppercase text-sm mb-3 block">Success Stories</span>
            <h2 class="text-4xl md:text-5xl font-black text-white uppercase tracking-tighter">
                Apa Kata <span class="text-yellow-300">Mitra Kami?</span>
            </h2>
            <p class="text-white/90 mt-4 text-lg max-w-2xl mx-auto">Lebih dari 500+ mitra telah bergabung dan sukses menjalankan bisnis bersama Excellent Team.</p>
        </div>

        <div class="swiper testimoniSwiper pb-12">
            <div class="swiper-wrapper">
                <?php
                $testimonis = [
                    [
                        'name' => 'Siti Aminah',
                        'city' => 'Jakarta Selatan',
                        'text' => 'Awalnya ragu karena nggak punya pengalaman dagang, tapi berkat bimbingan Excellent Team, sekarang omset saya stabil 15jt/bulan!',
                        'img' => 'https://i.pravatar.cc/150?img=32',
                        'stars' => 5
                    ],
                    [
                        'name' => 'Randi Kurniawan',
                        'city' => 'Bandung',
                        'text' => 'Paket Gold-nya lengkap banget. Hari ini booth dikirim, besoknya sudah bisa langsung jualan. Bahan bakunya juga disukai pembeli.',
                        'img' => 'https://i.pravatar.cc/150?img=11',
                        'stars' => 5
                    ],
                    [
                        'name' => 'Dewi Lestari',
                        'city' => 'Surabaya',
                        'text' => 'Support marketingnya juara! Saya dibantu buat konten promo di TikTok sampai akhirnya jualan saya viral di daerah sini.',
                        'img' => 'https://i.pravatar.cc/150?img=44',
                        'stars' => 5
                    ],
                    [
                        'name' => 'Agus Pratama',
                        'city' => 'Medan',
                        'text' => 'Balik modalnya cepet banget. Dalam 3 bulan uang investasi sudah kembali. Benar-benar peluang bisnis yang nyata.',
                        'img' => 'https://i.pravatar.cc/150?img=12',
                        'stars' => 5
                    ]
                ];

                foreach($testimonis as $t): ?>
                <div class="swiper-slide h-auto">
                    <div class="bg-white p-8 rounded-[2.5rem] shadow-2xl h-full flex flex-col transition-all duration-300 hover:-translate-y-2 border-b-4 border-yellow-400">
                        <div class="flex gap-1 mb-6 text-yellow-400">
                            <?php for($i=0; $i<$t['stars']; $i++): ?>
                                <i class="fa-solid fa-star text-sm"></i>
                            <?php endfor; ?>
                        </div>

                        <p class="text-slate-700 italic leading-relaxed mb-8 flex-grow">
                            "<?php echo $t['text']; ?>"
                        </p>

                        <div class="flex items-center gap-4 pt-6 border-t border-slate-100">
                            <img src="<?php echo $t['img']; ?>" alt="<?php echo $t['name']; ?>" class="w-14 h-14 rounded-2xl object-cover shadow-md border-2 border-[#FE026B]/10">
                            <div>
                                <h4 class="font-bold text-slate-900 leading-none mb-1"><?php echo $t['name']; ?></h4>
                                <p class="text-xs text-[#FE026B] font-bold uppercase tracking-wider"><?php echo $t['city']; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="swiper-pagination !bottom-0"></div>
        </div>
    </div>
</section>

<style>
/* Mengubah warna dot pagination Swiper agar senada */
.testimoniSwiper .swiper-pagination-bullet {
    background: #fff !important;
    opacity: 0.5;
}
.testimoniSwiper .swiper-pagination-bullet-active {
    background: #fde047 !important; /* Warna kuning agar kontras */
    opacity: 1;
    width: 25px;
    border-radius: 10px;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var swiperTesti = new Swiper(".testimoniSwiper", {
        slidesPerView: 1,
        spaceBetween: 20,
        loop: true,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        breakpoints: {
            768: { slidesPerView: 2, spaceBetween: 30 },
            1024: { slidesPerView: 3, spaceBetween: 30 }
        }
    });
});
</script>