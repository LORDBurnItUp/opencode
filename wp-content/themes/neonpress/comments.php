<?php
/**
 * Comments template
 * @package neonpress
 */
if (!defined('ABSPATH')) { exit; }

if (post_password_required()) { return; }
?>

<div id="comments" class="comments-area">
  <?php if (have_comments()) : ?>
    <h2 class="comments-title"><?php printf( _nx('One comment', '%1$s comments', get_comments_number(), 'comments title', 'neonpress'), number_format_i18n(get_comments_number()) ); ?></h2>
    <ol class="comment-list">
      <?php wp_list_comments(['style' => 'ol', 'short_ping' => true]); ?>
    </ol>
    <?php the_comments_pagination(['prev_text' => __('Newer', 'neonpress'), 'next_text' => __('Older', 'neonpress')]); ?>
  <?php endif; ?>

  <?php if (!comments_open() && get_comments_number()) : ?>
    <p class="no-comments"><?php esc_html_e('Comments are closed.', 'neonpress'); ?></p>
  <?php endif; ?>

  <?php comment_form(); ?>
</div>

