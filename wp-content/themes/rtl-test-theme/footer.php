<footer class="site-footer">
  <div class="footer-wrap">

    <!-- logo -->
    <div class="footer-top">
      <a class="footer-logo" href="<?php echo esc_url( home_url('/') ); ?>">
        <?php
        if ( function_exists('the_custom_logo') && has_custom_logo() ) {
          the_custom_logo();
        } else {
          echo '<span class="logo-fallback">RTL <small>HRVATSKA</small></span>';
        }
        ?>
      </a>
    </div>

    <!-- navigation -->
    <nav class="footer-nav" aria-label="Footer">
      <?php
      wp_nav_menu([
        'theme_location' => 'footer',
        'container'      => false,
        'menu_class'     => 'footer-menu',
        'depth'          => 1,
        'fallback_cb'    => '__return_empty_string',
      ]);
      ?>
    </nav>

    <!-- copyright -->
    <div class="footer-bottom">
      <p>Copyright &copy; <?php echo date('Y'); ?> RTL Hrvatska</p>
    </div>

  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
