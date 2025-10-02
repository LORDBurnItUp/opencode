<?php
if (!defined('ABSPATH')) { exit; }

add_action('init', function () {
    $labels = array(
        'name' => _x('Books', 'post type general name', 'futura-social'),
        'singular_name' => _x('Book', 'post type singular name', 'futura-social'),
        'menu_name' => _x('Books', 'admin menu', 'futura-social'),
        'name_admin_bar' => _x('Book', 'add new on admin bar', 'futura-social'),
        'add_new' => _x('Add New', 'book', 'futura-social'),
        'add_new_item' => __('Add New Book', 'futura-social'),
        'new_item' => __('New Book', 'futura-social'),
        'edit_item' => __('Edit Book', 'futura-social'),
        'view_item' => __('View Book', 'futura-social'),
        'all_items' => __('All Books', 'futura-social'),
        'search_items' => __('Search Books', 'futura-social'),
        'parent_item_colon' => __('Parent Books:', 'futura-social'),
        'not_found' => __('No books found.', 'futura-social'),
        'not_found_in_trash' => __('No books found in Trash.', 'futura-social')
    );

    $args = array(
        'labels' => $labels,
        'public' => true,
        'has_archive' => true,
        'show_in_rest' => true,
        'menu_position' => 21,
        'menu_icon' => 'dashicons-book',
        'supports' => array('title','editor','excerpt','thumbnail','comments','author','revisions'),
        'rewrite' => array('slug' => 'books'),
    );
    register_post_type('book', $args);

    register_taxonomy('genre', 'book', array(
        'label' => __('Genres','futura-social'),
        'public' => true,
        'show_in_rest' => true,
        'hierarchical' => true,
        'rewrite' => array('slug' => 'genre')
    ));
});

