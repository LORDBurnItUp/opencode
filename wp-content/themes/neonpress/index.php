<?php
/**
 * Index template (fallback)
 * @package neonpress
 */
if (!defined('ABSPATH')) { exit; }

get_header();
?>

<?php if (have_posts()) : ?>
  <div class="np-card-grid">
    <?php while (have_posts()) : the_post(); ?>
      <article id="post-<?php the_ID(); ?>" <?php post_class('np-card'); ?>>
        <a class="thumb" href="<?php the_permalink(); ?>">
          <?php if (has_post_thumbnail()) { the_post_thumbnail('large'); } ?>
        </a>
        <div class="content">
          <?php
            $cat = get_the_category();
            if (!empty($cat)) {
              echo '<span class="category">' . esc_html($cat[0]->name) . '</span>';
            }
          ?>
          <a class="title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
          <div class="meta"><?php echo esc_html(get_the_date()); ?> · <?php echo esc_html(get_the_author()); ?></div>
        </div>
      </article>
    <?php endwhile; ?>
  </div>

  <div class="np-pagination" style="display:flex;gap:10px;">
    <div><?php previous_posts_link(__('Newer', 'neonpress')); ?></div>
    <div><?php next_posts_link(__('Older', 'neonpress')); ?></div>
  </div>
<?php else : ?>
  <p><?php esc_html_e('No posts found.', 'neonpress'); ?></p>
<?php endif; ?>

<?php
get_footer();

