<?php
/**
 * Books archive template
 */
get_header();
?>
<header class="fs-hero">
  <div class="fs-container fs-hero-inner">
    <h1 class="fs-hero-title"><?php post_type_archive_title(); ?></h1>
    <?php
      $genres = get_terms(array('taxonomy' => 'genre', 'hide_empty' => true));
      if (!is_wp_error($genres) && !empty($genres)) {
        echo '<p class="fs-hero-sub">' . esc_html__('Browse by genre:', 'futura-social') . ' ';
        $links = array();
        foreach ($genres as $genre) {
          $links[] = '<a class="fs-btn-ghost" href="' . esc_url(get_term_link($genre)) . '">' . esc_html($genre->name) . '</a>';
        }
        echo join(' ', $links) . '</p>';
      }
    ?>
  </div>
</header>

<?php if (have_posts()) : ?>
  <div class="fs-container">
    <div class="fs-grid">
      <?php while (have_posts()) : the_post(); ?>
        <?php get_template_part('template-parts/content', get_post_type()); ?>
      <?php endwhile; ?>
    </div>
    <div class="fs-pagination mt-4">
      <?php the_posts_pagination(); ?>
    </div>
  </div>
<?php else : ?>
  <div class="fs-container fs-empty">
    <h2><?php esc_html_e('No books yet.', 'futura-social'); ?></h2>
  </div>
<?php endif; ?>
<?php get_footer(); ?>

