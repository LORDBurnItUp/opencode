<?php
/**
 * Front page with hero and unified grid
 */
get_header();
?>

<section class="fs-hero">
  <div class="fs-container fs-hero-inner">
    <h1 class="fs-hero-title"><?php bloginfo('name'); ?></h1>
    <p class="fs-hero-sub"><?php bloginfo('description'); ?></p>
    <div class="fs-hero-cta">
      <?php if (is_user_logged_in()) : ?>
        <a class="fs-btn" href="<?php echo esc_url( admin_url('post-new.php') ); ?>"><?php esc_html_e('New Post', 'futura-social'); ?></a>
        <?php if (function_exists('bp_groups_directory_permalink')): ?>
          <a class="fs-btn-ghost" href="<?php echo esc_url( bp_groups_directory_permalink() ); ?>"><?php esc_html_e('Explore Groups', 'futura-social'); ?></a>
        <?php endif; ?>
      <?php else :
        $login_page = get_page_by_path('login');
        $login_url = $login_page ? get_permalink($login_page) : wp_login_url();
      ?>
        <a class="fs-btn" href="<?php echo esc_url($login_url); ?>"><?php esc_html_e('Sign In', 'futura-social'); ?></a>
        <?php if (get_option('users_can_register')) : ?>
          <a class="fs-btn-ghost" href="<?php echo esc_url( wp_registration_url() ); ?>"><?php esc_html_e('Create Account', 'futura-social'); ?></a>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
  </section>

<?php
$post_types = array('post');
if (post_type_exists('book')) { $post_types[] = 'book'; }
$paged = max(1, (int) get_query_var('paged'), (int) get_query_var('page'));
$grid = new WP_Query(array(
  'post_type' => $post_types,
  'posts_per_page' => 12,
  'paged' => $paged,
));
?>

<?php if ($grid->have_posts()) : ?>
  <div class="fs-grid">
    <?php while ($grid->have_posts()) : $grid->the_post(); ?>
      <?php get_template_part('template-parts/content', get_post_type()); ?>
    <?php endwhile; ?>
  </div>
  <div class="fs-pagination mt-4">
    <?php
      echo paginate_links(array(
        'total' => $grid->max_num_pages,
        'current' => $paged ?: 1,
        'prev_text' => '&larr;',
        'next_text' => '&rarr;',
      ));
    ?>
  </div>
<?php else : ?>
  <div class="fs-empty">
    <h2><?php esc_html_e('Nothing here yet.', 'futura-social'); ?></h2>
    <p><?php esc_html_e('Publish your first post to get started.', 'futura-social'); ?></p>
  </div>
<?php endif; wp_reset_postdata(); ?>

<?php get_footer(); ?>

