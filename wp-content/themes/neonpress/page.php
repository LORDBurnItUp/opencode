<?php
/**
 * Page template
 * @package neonpress
 */
if (!defined('ABSPATH')) { exit; }
get_header();
?>

<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
  <article id="post-<?php the_ID(); ?>" <?php post_class('np-article'); ?>>
    <header>
      <h1><?php the_title(); ?></h1>
    </header>
    <div class="entry-content">
      <?php the_content(); ?>
    </div>
    <?php if (comments_open() || get_comments_number()) : ?>
      <footer class="np-comments">
        <?php comments_template(); ?>
      </footer>
    <?php endif; ?>
  </article>
<?php endwhile; endif; ?>

<?php get_footer(); ?>

