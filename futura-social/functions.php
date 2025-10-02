<?php
if (!defined('ABSPATH')) {
    exit;
}

function futura_social_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('comment-form','comment-list','gallery','caption','style','script','navigation-widgets'));
    add_theme_support('custom-logo', array(
        'height' => 128,
        'width' => 512,
        'flex-height' => true,
        'flex-width' => true,
    ));

    register_nav_menus(array(
        'primary' => __('Primary Menu', 'futura-social'),
        'user' => __('User Menu', 'futura-social'),
    ));
}
add_action('after_setup_theme', 'futura_social_setup');

function futura_social_scripts() {
    $theme_version = wp_get_theme()->get('Version');
    wp_enqueue_style('futura-social-main', get_template_directory_uri() . '/assets/css/main.css', array(), $theme_version, 'all');
    wp_enqueue_script('futura-social-main', get_template_directory_uri() . '/assets/js/main.js', array(), $theme_version, true);
}
add_action('wp_enqueue_scripts', 'futura_social_scripts');

function futura_social_editor_assets() {
    wp_enqueue_style('futura-social-editor', get_template_directory_uri() . '/assets/css/main.css', array(), wp_get_theme()->get('Version'));
}
add_action('enqueue_block_editor_assets', 'futura_social_editor_assets');

function futura_social_body_classes($classes) {
    $classes[] = 'theme-futura-social';
    return $classes;
}
add_filter('body_class', 'futura_social_body_classes');

$buddyboss_file = get_template_directory() . '/inc/buddyboss.php';
if (file_exists($buddyboss_file)) {
    require_once $buddyboss_file;
}

// Register CPT Book + Genres
$cpt_book_file = get_template_directory() . '/inc/cpt-book.php';
if (file_exists($cpt_book_file)) {
    require_once $cpt_book_file;
}

