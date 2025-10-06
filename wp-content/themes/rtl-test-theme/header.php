<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header class="site-header">
  <div class="header-bar">
    <div class="wrap">

      <!-- LOGO -->
      <div class="site-logo">
        <?php if ( function_exists('the_custom_logo') && has_custom_logo() ) { the_custom_logo(); }
        else { echo '<span class="logo-fallback">RTL <small>HRVATSKA</small></span>'; } ?>
      </div>

      <!-- ACTIONS right: search + hamburger -->
      <div class="header-actions">
        <a class="icon-btn" href="<?php echo esc_url(home_url('/?s=')); ?>" aria-label="Search">
          <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/search.png" alt="" width="22" height="22">
        </a>

        <!-- IMPORTANT: hamburger class + aria -->
        <button class="icon-btn hamburger" type="button"
                aria-label="Open navigation" aria-controls="mobileMenu" aria-expanded="false">
          <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/menu.png" alt="" width="24" height="24">
        </button>
      </div>
    </div>
  </div>

  <!-- DESKTOP NAV (visible only on desktop) -->
  <nav class="primary-nav" aria-label="Primary">
      <?php wp_nav_menu([
        'theme_location' => 'primary',
        'container'      => false,
        'menu_class'     => 'menu',
        'fallback_cb'    => '__return_empty_string',
      ]); ?>
  </nav>

  <!-- MOBILE NAV (hidden until hamburger is clicked) -->
  <nav id="mobileMenu" class="mobile-nav" aria-label="Mobile Primary" hidden>
    <?php wp_nav_menu([
      'theme_location' => 'primary',
      'container'      => false,
      'menu_class'     => 'mobile-menu',
      'fallback_cb'    => '__return_empty_string',
    ]); ?>
  </nav>
</header>

