<?php
/**
 * Single Post template
 * @package neonpress
 */
if (!defined('ABSPATH')) { exit; }
get_header();
?>

<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
  <article id="post-<?php the_ID(); ?>" <?php post_class('np-article'); ?>>
    <header>
      <h1><?php the_title(); ?></h1>
      <p class="meta"><?php echo esc_html(get_the_date()); ?> · <?php echo esc_html(get_the_author()); ?></p>
      <?php if (has_post_thumbnail()) { the_post_thumbnail('large'); } ?>
    </header>
    <div class="entry-content">
      <?php the_content(); ?>
    </div>
    <footer class="np-comments">
      <?php comments_template(); ?>
    </footer>
  </article>
<?php endwhile; endif; ?>

<?php get_footer(); ?>

