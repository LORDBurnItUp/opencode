<?php
/**
 * Basic BuddyBoss/BuddyPress compatibility helpers
 */

if (!defined('ABSPATH')) { exit; }

// Add body class when BuddyBoss/BuddyPress is active
add_filter('body_class', function ($classes) {
    if (function_exists('bp_is_active')) {
        $classes[] = 'has-buddyboss';
    }
    return $classes;
});

// Surface a gentle admin notice to install BuddyBoss when not active
add_action('admin_notices', function () {
    if (!current_user_can('activate_plugins')) { return; }
    if (function_exists('bp_is_active')) { return; }
    echo '<div class="notice notice-info is-dismissible"><p>'
        . esc_html__('BuddyBoss/BuddyPress is not active. For social features (profiles, groups, activity), install BuddyBoss Platform.', 'futura-social')
        . '</p></div>';
});

