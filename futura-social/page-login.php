<?php
/**
 * Template Name: Login
 */
get_header();

if (is_user_logged_in()) {
  wp_safe_redirect( home_url('/') );
  exit;
}

$args = array(
  'echo' => false,
  'form_id' => 'fs-loginform',
  'label_username' => __( 'Username or Email Address' ),
  'label_password' => __( 'Password' ),
  'label_remember' => __( 'Remember Me' ),
  'label_log_in' => __( 'Log In' ),
  'remember' => true,
  'value_username' => '',
  'value_remember' => false
);
$login_form = wp_login_form($args);
?>

<section class="fs-hero">
  <div class="fs-container fs-hero-inner">
    <h1 class="fs-hero-title"><?php esc_html_e('Welcome back', 'futura-social'); ?></h1>
    <p class="fs-hero-sub"><?php esc_html_e('Sign in to publish, comment, and join groups.', 'futura-social'); ?></p>
  </div>
</section>

<div class="fs-container">
  <div class="fs-card fs-col-6" style="padding:24px; margin-inline:auto">
    <?php echo $login_form; ?>
    <?php if (get_option('users_can_register')) : ?>
      <p class="mt-3">
        <a class="fs-btn-ghost" href="<?php echo esc_url( wp_registration_url() ); ?>"><?php esc_html_e('Create a new account', 'futura-social'); ?></a>
      </p>
    <?php endif; ?>
  </div>
</div>

<?php get_footer(); ?>

