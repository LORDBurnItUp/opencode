<?php
/**
 * Header template
 *
 * @package neonpress
 */
if (!defined('ABSPATH')) { exit; }
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<a class="screen-reader-text" href="#content"><?php esc_html_e('Skip to content', 'neonpress'); ?></a>

<header class="np-header">
  <div class="container np-header-inner">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="np-brand">
      <span class="np-brand-badge"><?php echo wp_kses_post(neonpress_icon('logo')); ?></span>
      <span class="name"><?php bloginfo('name'); ?></span>
    </a>

    <nav class="np-nav" role="navigation" aria-label="Primary">
      <?php
        wp_nav_menu([
          'theme_location' => 'primary',
          'container' => false,
          'menu_class' => 'menu',
          'fallback_cb' => false,
          'depth' => 1,
        ]);
      ?>
    </nav>

    <div class="np-actions">
      <?php echo neonpress_render_account_links(); ?>
      <button class="np-button" aria-label="Open menu" data-np-menu-toggle="true"><?php echo wp_kses_post(neonpress_icon('menu')); ?></button>
    </div>
  </div>
</header>

<div class="np-modal" aria-hidden="true">
  <div class="panel">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
      <strong><?php esc_html_e('Account', 'neonpress'); ?></strong>
      <button class="np-button" data-np-login-close="true"><?php esc_html_e('Close', 'neonpress'); ?></button>
    </div>
    <?php echo do_shortcode('[neonpress_login]'); ?>
  </div>
</div>

<main id="content" class="np-main">
  <div class="container">
