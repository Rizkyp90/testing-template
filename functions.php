<?php 
    function tema_kemitraan_scripts() {
    // 1. Tailwind CSS (untuk styling)
    wp_enqueue_script('tailwind-cdn', 'https://cdn.tailwindcss.com');

    // 2. Swiper CSS & JS (untuk slider)
    wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css');
    wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), null, true);

    // 3. Font Awesome (untuk ikon)
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css');
}
add_action('wp_enqueue_scripts', 'tema_kemitraan_scripts');
?>

