<?php
/**
 * Single Book template
 */
get_header();
?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
  <header class="fs-hero">
    <div class="fs-container fs-hero-inner">
      <h1 class="fs-hero-title"><?php the_title(); ?></h1>
      <p class="fs-hero-sub fs-card-meta">
        <?php
          $terms = get_the_terms(get_the_ID(), 'genre');
          if ($terms && !is_wp_error($terms)) {
            echo esc_html__('Genres: ', 'futura-social');
            echo esc_html( join(', ', wp_list_pluck($terms, 'name')) );
          }
        ?>
      </p>
    </div>
  </header>
  <div class="fs-container">
    <div class="fs-card fs-col-12" style="padding:24px">
      <?php if (has_post_thumbnail()) : ?>
        <div class="fs-card-media mb-3"><?php the_post_thumbnail('large'); ?></div>
      <?php endif; ?>
      <?php the_content(); ?>
    </div>
    <?php if ( comments_open() || get_comments_number() ) : ?>
      <div class="mt-4">
        <?php comments_template(); ?>
      </div>
    <?php endif; ?>
  </div>
<?php endwhile; endif; ?>
<?php get_footer(); ?>

