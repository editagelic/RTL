<?php
/**
 * Template Name: Article
 */
get_header(); ?>

<main class="wrap article-layout">
  <article <?php post_class('article-content'); ?>>
    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

      <header class="article-header">
        <?php
          // Nadnaslov: ACF ako postoji, inače native custom field
          $nadnaslov = function_exists('get_field')
            ? get_field('nadnaslov')
            : get_post_meta( get_the_ID(), 'nadnaslov', true );

          if ( !empty($nadnaslov) ) :
        ?>
          <p class="article-kicker"><?php echo esc_html( $nadnaslov ); ?></p>
        <?php endif; ?>

        <h1 class="article-title"><?php the_title(); ?></h1>

            <p class="article-meta">
            <span class="meta-label">Vrijeme objave:</span>
            <time datetime="<?php echo esc_attr( get_the_time('c') ); ?>">
                <?php echo esc_html( wp_date( 'j. F Y.', get_post_time('U') ) ); ?>
            </time>
            </p>

      </header>

      <?php if ( has_post_thumbnail() ) : ?>
        <figure class="article-figure">
          <?php the_post_thumbnail( 'large', ['class' => 'featured-image'] ); ?>
        </figure>
      <?php endif; ?>

      <div class="article-body">
        <?php the_content(); ?>
      </div>

    <?php endwhile; endif; ?>
  </article>

  <aside class="article-sidebar">
    <?php get_sidebar(); ?>
  </aside>
</main>

<?php get_footer(); ?>
