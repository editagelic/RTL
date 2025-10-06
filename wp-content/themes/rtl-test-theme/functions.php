<?php
// Theme setup
add_action('after_setup_theme', function () {
  add_theme_support('title-tag');                 // 1) title tag
  add_theme_support('post-thumbnails');           // 2) featured images
  add_theme_support('custom-logo', ['flex-height'=>true,'flex-width'=>true]);

  register_nav_menus([                            // 3) registracija menija
    'primary' => __('Primary Menu', 'rtl-test'),
    'footer'  => __('Footer Menu',  'rtl-test'),
  ]);

  
  add_theme_support('html5', ['search-form','gallery','caption','script','style']);
});

// Sidebar (nije traženo, ali ok)
add_action('widgets_init', function () {
  register_sidebar([
    'name'          => 'Primary Sidebar',
    'id'            => 'primary-sidebar',
    'before_widget' => '<section class="widget">',
    'after_widget'  => '</section>',
    'before_title'  => '<h3 class="widget-title">',
    'after_title'   => '</h3>',
  ]);
});

// 4) Enqueue CSS/JS
add_action('wp_enqueue_scripts', function () {
  // Google fonts (Hanken 500/700, Roboto 400/700)
  wp_enqueue_style(
    'theme-fonts',
    'https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@500;700&family=Roboto:wght@400;700&display=swap',
    [],
    null
  );

  // Glavni CSS – verzioniran preko filemtime i OVISI o fontovima
  wp_enqueue_style(
    'rtl-style',
    get_stylesheet_uri(),
    ['theme-fonts'],
    filemtime(get_stylesheet_directory() . '/style.css')
  );

  // JS (hamburger toggle) – provjeri da datoteka postoji
  wp_enqueue_script(
    'rtl-header',
    get_stylesheet_directory_uri() . '/assets/js/header.js',
    [],
    filemtime(get_stylesheet_directory() . '/assets/js/header.js'),
    true
  );
});
