<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excellent Produk - Kemitraan Modern</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        .glass { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(10px); }
        .hero-full {
            background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1513135065346-a098a63a71ee?auto=format&fit=crop&q=80&w=1920');
            background-size: cover; background-position: center; background-attachment: fixed;
        }
        .swiper { width: 100%; padding-top: 50px; padding-bottom: 50px; }
        .swiper-slide { background-position: center; background-size: cover; width: 300px; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 font-sans">

<?php 
    include 'includes/navbar.php'; 
    include 'includes/hero.php'; 
    include 'includes/about.php'; 
    include 'includes/testimoni.php';
    include 'includes/varian.php';
    include 'includes/promo.php';
    include 'includes/paket-kemitraan.php';
    include 'includes/perbandingan-paket.php';
    include 'includes/potensi-untung.php';
    include 'includes/benefit.php';
    include 'includes/contact.php';
    include 'includes/excellent-team.php';
    include 'includes/footer.php';
?>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        var swiper = new Swiper(".mySwiper", {
            effect: "coverflow",
            grabCursor: true,
            centeredSlides: true,
            slidesPerView: "auto",
            loop: true,
            coverflowEffect: { rotate: 50, stretch: 0, depth: 100, modifier: 1, slideShadows: true },
            navigation: { nextEl: ".swiper-button-next-custom", prevEl: ".swiper-button-prev-custom" },
            autoplay: { delay: 2500, disableOnInteraction: false },
        });
    </script>

<a href="https://wa.me/62812345678?text=Halo%20Excellent%20Team,%20saya%20tertarik%20dengan%20paket%20kemitraannya" 
   target="_blank" 
   class="fixed bottom-6 right-6 z-[999] group flex items-center"
   aria-label="Chat WhatsApp">
    
    <span class="mr-3 bg-white px-4 py-2 rounded-xl shadow-lg text-sm font-bold text-slate-700 opacity-0 group-hover:opacity-100 transition-all duration-300 translate-x-4 group-hover:translate-x-0 hidden md:block">
        Tanya Admin Sekarang
    </span>

    <div class="bg-green-500 text-white w-16 h-16 rounded-full flex items-center justify-center shadow-[0_10px_25px_rgba(34,197,94,0.4)] hover:bg-green-600 hover:scale-110 transition-all duration-300 relative">
        <i class="fa-brands fa-whatsapp text-3xl"></i>
        
        <span class="absolute inset-0 rounded-full bg-green-500 animate-ping opacity-20"></span>
    </div>
</a>
</body>
</html>