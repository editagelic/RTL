<?php
/**
 * Sidebar template part: "Imate zanimljivu priču, fotografiju ili video?"
 */
?>
<?php
// template-parts/sidebar/story-box.php
$contact = get_page_by_path('kontakt'); // promijeni slug ako treba
$link    = $contact ? get_permalink($contact) : 'mailto:redakcija@example.com';
?>
<section class="story-box" aria-labelledby="story-box-title">
  <h3 id="story-box-title">Imate zanimljivu priču, fotografiju ili video?</h3>
  <a class="btn btn-primary" href="<?php echo esc_url($link); ?>">Pošalji</a>
</section>

