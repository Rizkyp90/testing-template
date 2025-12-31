<section id="perbandingan" class="py-16 relative overflow-hidden bg-slate-50">
    <div class="absolute inset-0 z-0 opacity-10 pointer-events-none">
        <img src="https://images.unsplash.com/photo-1556742049-13da736c7459?auto=format&fit=crop&q=80&w=1920" 
             class="w-full h-full object-cover" 
             alt="background pattern">
    </div>

    <div class="max-w-4xl mx-auto px-4 relative z-10"> 
        <div class="text-center mb-10">
            <span class="text-[#FE026B] font-bold tracking-[0.3em] uppercase text-[10px] mb-2 block">Comparison Chart</span>
            <h2 class="text-3xl md:text-4xl font-black text-slate-900 uppercase tracking-tighter leading-none">
                Perbandingan <span class="text-[#FE026B]">Fasilitas</span>
            </h2>
            <div class="w-16 h-1 bg-[#FE026B] mx-auto mt-4 rounded-full"></div>
        </div>

        <div class="overflow-hidden rounded-[2rem] shadow-[0_15px_40px_rgba(0,0,0,0.08)] border border-white bg-white">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr>
                            <th class="p-4 bg-slate-800 text-white text-[10px] font-black uppercase tracking-widest border-r border-slate-700">
                                Fasilitas
                            </th>
                            <th class="p-4 text-center bg-slate-700 text-white w-1/4 border-r border-slate-600">
                                <span class="text-xs font-black uppercase">Paket Gold</span>
                            </th>
                            <th class="p-4 text-center bg-[#FE026B] text-white w-1/4">
                                <span class="text-xs font-black uppercase">Paket Tenda</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="text-slate-700 text-[11px] font-bold"> 
                        <?php
                        $features = [
                            ['label' => 'Booth Gold Exclusive', 'gold' => true, 'tendaan' => true],
                            ['label' => 'Set Tenda 2x2m', 'gold' => true, 'tendaan' => false],
                            ['label' => 'Meja Lipat Pro', 'gold' => true, 'tendaan' => false],
                            ['label' => 'Jenis Kompor', 'gold' => 'Mawar', 'tendaan' => '1 Tungku'],
                            ['label' => 'Spanduk Banner', 'gold' => true, 'tendaan' => false],
                            ['label' => 'Y-Banner Pro', 'gold' => true, 'tendaan' => true],
                            ['label' => 'Apron / Celemek', 'gold' => true, 'tendaan' => true],
                            ['label' => 'Daftar Menu Cetak', 'gold' => true, 'tendaan' => true],
                            ['label' => 'Alat Potong Kentang', 'gold' => true, 'tendaan' => true],
                            ['label' => 'Botol Shaker', 'gold' => true, 'tendaan' => true],
                            ['label' => 'Torch (Alat Bakar)', 'gold' => true, 'tendaan' => true],
                            ['label' => 'Tepung Crispy', 'gold' => true, 'tendaan' => '1kg'],
                            ['label' => 'Timbangan Digital', 'gold' => true, 'tendaan' => true],
                            ['label' => 'Saringan Stainless', 'gold' => true, 'tendaan' => false],
                        ];

                        foreach($features as $f): ?>
                        <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition-colors">
                            <td class="p-3 border-r border-slate-100 text-slate-600 uppercase tracking-tight">
                                <?php echo $f['label']; ?>
                            </td>
                            
                            <td class="p-3 text-center border-r border-slate-100">
                                <?php if($f['tendaan'] === true): ?>
                                    <i class="fa-solid fa-check text-green-500 text-sm"></i>
                                <?php elseif($f['tendaan'] === false): ?>
                                    <i class="fa-solid fa-xmark text-red-200 text-sm"></i>
                                <?php else: ?>
                                    <span class="text-[9px] font-black bg-slate-100 px-2 py-0.5 rounded-full"><?php echo $f['tendaan']; ?></span>
                                <?php endif; ?>
                            </td>

                            <td class="p-3 text-center bg-[#FE026B]/5">
                                <?php if($f['gold'] === true): ?>
                                    <i class="fa-solid fa-check text-[#FE026B] text-sm"></i>
                                <?php elseif($f['gold'] === false): ?>
                                    <i class="fa-solid fa-xmark text-red-200 text-sm"></i>
                                <?php else: ?>
                                    <span class="text-[9px] font-black bg-[#FE026B] text-white px-2 py-0.5 rounded-full"><?php echo $f['gold']; ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="bg-slate-50">
                            <td class="p-4 border-r border-slate-200 text-[9px] uppercase font-black text-slate-400">Excellent Partnership</td>
                            <td class="p-4 text-center border-r border-slate-200">
                                <a href="https://wa.me/62812345678" class="text-[#FE026B] font-black uppercase text-[10px] hover:underline">Pilih Tenda</a>
                            </td>
                            <td class="p-4 text-center bg-[#FE026B]/10">
                                <a href="https://wa.me/62812345678" class="text-[#FE026B] font-black uppercase text-[10px] hover:underline">Pilih Gold</a>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</section>