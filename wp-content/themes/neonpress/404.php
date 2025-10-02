<?php
/**
 * 404 template
 * @package neonpress
 */
if (!defined('ABSPATH')) { exit; }
get_header();
?>

<section class="np-article" style="text-align:center;">
  <h1>404</h1>
  <p><?php esc_html_e('The page you are looking for could not be found.', 'neonpress'); ?></p>
  <?php get_search_form(); ?>
  <p><a class="np-button" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Go Home', 'neonpress'); ?></a></p>
</section>

<?php get_footer(); ?>

