<?php
/**
 * Front Page template
 * @package neonpress
 */
if (!defined('ABSPATH')) { exit; }

get_header();
?>

<section class="np-hero">
  <div class="container wrap">
    <div>
      <h1 class="title"><?php bloginfo('name'); ?></h1>
      <p class="subtitle"><?php bloginfo('description'); ?></p>
      <div style="margin-top:16px;display:flex;gap:12px;">
        <a class="np-button" href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>"><?php esc_html_e('Read Articles', 'neonpress'); ?></a>
        <?php if (function_exists('bp_get_directory_permalink')): ?>
          <a class="np-button" href="<?php echo esc_url(bp_get_directory_permalink('members')); ?>"><?php esc_html_e('Explore Community', 'neonpress'); ?></a>
        <?php endif; ?>
      </div>
    </div>
    <div>
      <?php echo do_shortcode('[neonpress_login]'); ?>
    </div>
  </div>
</section>

<?php if (have_posts()) : ?>
  <h2 style="margin:10px 0 10px;">Latest</h2>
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
<?php endif; ?>

<?php
get_footer();

