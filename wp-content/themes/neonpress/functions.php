<?php
/**
 * NeonPress Theme functions and definitions
 *
 * @package neonpress
 */

if (!defined('ABSPATH')) {
  exit;
}

define('NEONPRESS_VERSION', '0.1.0');

// Set content width for embeds and media.
if (!isset($content_width)) {
  $content_width = 900;
}

// Theme setup
add_action('after_setup_theme', function () {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('automatic-feed-links');
  add_theme_support('responsive-embeds');
  add_theme_support('html5', [
    'search-form',
    'comment-form',
    'comment-list',
    'gallery',
    'caption',
    'style',
    'script',
  ]);

  register_nav_menus([
    'primary' => __('Primary Menu', 'neonpress'),
    'footer' => __('Footer Menu', 'neonpress'),
  ]);
});

// Enqueue styles and scripts
add_action('wp_enqueue_scripts', function () {
  $theme_uri = get_template_directory_uri();

  // Google Fonts: futuristic sans + mono
  wp_enqueue_style(
    'neonpress-fonts',
    'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&family=Space+Mono:wght@400;700&display=swap',
    [],
    null
  );

  // Main theme stylesheet
  wp_enqueue_style(
    'neonpress-neon',
    $theme_uri . '/assets/css/neon.css',
    ['neonpress-fonts'],
    filemtime(get_template_directory() . '/assets/css/neon.css')
  );

  // BuddyPress compatibility styles (if active)
  if (function_exists('bp_is_active')) {
    $bp_css_path = get_template_directory() . '/assets/css/buddypress.css';
    if (file_exists($bp_css_path)) {
      wp_enqueue_style(
        'neonpress-buddypress',
        $theme_uri . '/assets/css/buddypress.css',
        ['neonpress-neon'],
        filemtime($bp_css_path)
      );
    }
  }

  // Theme JS
  wp_enqueue_script(
    'neonpress-js',
    $theme_uri . '/assets/js/neon.js',
    ['jquery'],
    filemtime(get_template_directory() . '/assets/js/neon.js'),
    true
  );

  // Threaded comments
  if (is_singular() && comments_open() && get_option('thread_comments')) {
    wp_enqueue_script('comment-reply');
  }
});

// Utility: render login/account links
function neonpress_render_account_links() {
  if (is_user_logged_in()) {
    $current_user = wp_get_current_user();
    $display = $current_user->display_name ?: $current_user->user_login;
    $profile_url = function_exists('bp_core_get_user_domain')
      ? bp_core_get_user_domain($current_user->ID)
      : get_edit_profile_url($current_user->ID);

    return '<a class="np-account np-auth" href="' . esc_url($profile_url) . '"><span class="np-user">' . esc_html($display) . '</span></a>' .
      '<a class="np-button np-logout" href="' . esc_url(wp_logout_url(home_url('/'))) . '">' . esc_html__('Log out', 'neonpress') . '</a>';
  }

  // Logged out: open modal
  return '<button class="np-button np-login" data-np-login-open="true">' . esc_html__('Log in', 'neonpress') . '</button>';
}

// Shortcode: [neonpress_login]
add_shortcode('neonpress_login', function ($atts) {
  if (is_user_logged_in()) {
    $current_user = wp_get_current_user();
    $name = $current_user->display_name ?: $current_user->user_login;
    $profile_url = function_exists('bp_core_get_user_domain')
      ? bp_core_get_user_domain($current_user->ID)
      : get_edit_profile_url($current_user->ID);

    ob_start();
    ?>
    <div class="np-logged-in">
      <p><?php echo esc_html(sprintf(__('Welcome, %s!', 'neonpress'), $name)); ?></p>
      <div class="np-login-actions">
        <a class="np-button" href="<?php echo esc_url($profile_url); ?>"><?php esc_html_e('My Profile', 'neonpress'); ?></a>
        <a class="np-button np-logout" href="<?php echo esc_url(wp_logout_url(home_url('/'))); ?>"><?php esc_html_e('Log out', 'neonpress'); ?></a>
      </div>
    </div>
    <?php
    return ob_get_clean();
  }

  $args = [
    'echo' => false,
    'form_id' => 'neonpress-loginform',
    'label_username' => __('Username or Email', 'neonpress'),
    'label_password' => __('Password', 'neonpress'),
    'label_log_in' => __('Log in', 'neonpress'),
    'remember' => true,
    'redirect' => home_url('/'),
  ];
  $form = wp_login_form($args);
  return '<div class="np-login-form">' . $form . '</div>';
});

// Register widget areas (sidebar/footer)
add_action('widgets_init', function () {
  register_sidebar([
    'name' => __('Primary Sidebar', 'neonpress'),
    'id' => 'sidebar-1',
    'before_widget' => '<section id="%1$s" class="widget %2$s">',
    'after_widget' => '</section>',
    'before_title' => '<h3 class="widget-title">',
    'after_title' => '</h3>',
  ]);
});

// Helper to safely output SVG icons (placeholder simple implementation)
function neonpress_icon($name) {
  $icons = [
    'logo' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 12C4 7.582 7.582 4 12 4s8 3.582 8 8-3.582 8-8 8-8-3.582-8-8z" stroke="currentColor" stroke-width="2"/><path d="M8 12h8" stroke="currentColor" stroke-width="2"/><path d="M12 8v8" stroke="currentColor" stroke-width="2"/></svg>',
    'menu' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3 6h18M3 12h18M3 18h18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
  ];
  return $icons[$name] ?? '';
}

