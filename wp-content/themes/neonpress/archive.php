<?php
/**
 * Archive template
 * @package neonpress
 */
if (!defined('ABSPATH')) { exit; }
get_header();
?>

<header class="np-article" style="margin-bottom:16px;">
  <h1><?php the_archive_title(); ?></h1>
  <div class="subtitle"><?php the_archive_description(); ?></div>
  </header>

<?php if (have_posts()) : ?>
  <div class="np-card-grid">
  <?php while (have_posts()) : the_post(); ?>
    <article id="post-<?php the_ID(); ?>" <?php post_class('np-card'); ?>>
      <a class="thumb" href="<?php the_permalink(); ?>">
        <?php if (has_post_thumbnail()) { the_post_thumbnail('large'); } ?>
      </a>
      <div class="content">
        <a class="title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        <div class="meta"><?php echo esc_html(get_the_date()); ?></div>
      </div>
    </article>
  <?php endwhile; ?>
  </div>
  <?php the_posts_pagination(); ?>
<?php else : ?>
  <p><?php esc_html_e('No posts found.', 'neonpress'); ?></p>
<?php endif; ?>

<?php get_footer(); ?>

