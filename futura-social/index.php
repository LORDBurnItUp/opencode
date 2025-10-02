<?php
/**
 * Index template
 */
get_header();
?>
<?php if (have_posts()) : ?>
  <div class="fs-grid">
    <?php while (have_posts()) : the_post(); ?>
      <?php get_template_part('template-parts/content', get_post_type()); ?>
    <?php endwhile; ?>
  </div>
  <div class="fs-pagination">
    <?php the_posts_pagination(); ?>
  </div>
<?php else : ?>
  <div class="fs-empty">
    <h2><?php esc_html_e('Nothing here yet.', 'futura-social'); ?></h2>
    <p><?php esc_html_e('Publish your first post to get started.', 'futura-social'); ?></p>
  </div>
<?php endif; ?>
<?php
get_footer();

