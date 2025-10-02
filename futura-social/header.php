<?php
/**
 * Header template
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="fs-header">
  <div class="fs-container fs-header-inner">
    <div class="fs-brand">
      <a href="<?php echo esc_url(home_url('/')); ?>" class="fs-logo">
        <?php if (has_custom_logo()) { the_custom_logo(); } else { bloginfo('name'); } ?>
      </a>
    </div>
    <button class="fs-nav-toggle" aria-expanded="false" aria-controls="primary-menu" aria-label="<?php esc_attr_e('Toggle navigation','futura-social'); ?>">
      <span class="fs-burger"></span>
    </button>
    <nav class="fs-nav" aria-label="<?php esc_attr_e('Primary','futura-social'); ?>">
      <?php
        wp_nav_menu(array(
          'theme_location' => 'primary',
          'menu_id' => 'primary-menu',
          'container' => false,
          'fallback_cb' => function () {
              echo '<ul id="primary-menu" class="menu"><li><a href="' . esc_url(admin_url('nav-menus.php')) . '">' . esc_html__('Set up menu', 'futura-social') . '</a></li></ul>';
          },
        ));
      ?>
    </nav>
    <div class="fs-user">
      <?php if (is_user_logged_in()) :
        $profile_url = function_exists('bp_loggedin_user_domain') ? bp_loggedin_user_domain() : get_edit_profile_url(get_current_user_id());
      ?>
        <a class="fs-btn fs-btn-ghost" href="<?php echo esc_url($profile_url); ?>"><?php esc_html_e('Profile','futura-social'); ?></a>
        <?php if (function_exists('bp_groups_directory_permalink')): ?>
          <a class="fs-btn fs-btn-ghost" href="<?php echo esc_url(bp_groups_directory_permalink()); ?>"><?php esc_html_e('Groups','futura-social'); ?></a>
        <?php endif; ?>
        <a class="fs-btn" href="<?php echo esc_url(wp_logout_url(home_url('/'))); ?>"><?php esc_html_e('Logout','futura-social'); ?></a>
      <?php else :
        $login_page = get_page_by_path('login');
        $login_url = $login_page ? get_permalink($login_page) : wp_login_url();
      ?>
        <a class="fs-btn" href="<?php echo esc_url($login_url); ?>"><?php esc_html_e('Login','futura-social'); ?></a>
      <?php endif; ?>
    </div>
  </div>
  
</header>
<main class="fs-main fs-container">

