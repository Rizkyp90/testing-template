<section id="about" class="py-24 bg-white relative overflow-hidden">
    <div class="absolute top-0 left-0 w-96 h-96 bg-[#FE026B]/5 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
    
    <div class="max-w-7xl mx-auto px-4 relative z-10">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="order-2 md:order-1" data-aos="fade-right">
                <div class="inline-block px-5 py-2 rounded-full bg-[#FE026B]/10 text-[#FE026B] text-xs font-black uppercase tracking-[0.2em] mb-6">
                    Sejarah & Kualitas
                </div>
                <h2 class="text-4xl md:text-5xl font-black text-slate-900 mb-8 leading-tight tracking-tighter uppercase">
                    Filosofi Rasa Yang <span class="text-[#FE026B]">Tak Terlupakan</span>
                </h2>
                <div class="space-y-6 text-lg text-slate-600 leading-relaxed font-medium">
                    <p>Berawal dari semangat menghadirkan kuliner premium namun tetap terjangkau, <strong class="text-[#FE026B] font-black">Excellent Team</strong> hadir sebagai mitra inovatif untuk mewujudkan impian bisnis Anda menjadi nyata.</p>
                </div>

                <div class="mt-10 grid grid-cols-2 gap-4">
                    <?php 
                    $features = ['Bahan Baku Halal', 'Resep Teruji', 'Inovasi Menu', 'Support System'];
                    foreach($features as $f): ?>
                    <div class="flex items-center space-x-3 bg-slate-50 p-4 rounded-2xl border border-slate-100 transition-all hover:border-[#FE026B]/30 hover:bg-white group">
                        <div class="bg-[#FE026B] text-white p-1.5 rounded-full shadow-lg shadow-pink-200">
                            <i class="fa-solid fa-check text-[10px]"></i>
                        </div>
                        <span class="font-black text-slate-700 text-xs uppercase tracking-tight"><?= $f ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="order-1 md:order-2" data-aos="zoom-in">
                <div class="relative">
                    <div class="relative rounded-[3.5rem] overflow-hidden shadow-2xl border-[12px] border-white">
                        <img src="https://images.unsplash.com/photo-1552566626-52f8b828add9?w=800" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-tr from-[#FE026B]/10 to-transparent"></div>
                    </div>

                    <div class="absolute -bottom-6 -left-6 bg-white p-8 rounded-[2.5rem] shadow-2xl border border-slate-50 text-center min-w-[160px]">
                        <p class="text-5xl font-black text-[#FE026B] leading-none mb-2">10+</p>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-tight">Tahun<br>Pengalaman</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>