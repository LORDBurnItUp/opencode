<?php
/**
 * Custom comments template
 */
if (post_password_required()) { return; }
?>

<section id="comments" class="fs-card" style="padding:24px">
  <?php if (have_comments()) : ?>
    <h2 class="mb-3"><?php printf( esc_html(_nx('One comment', '%1$s comments', get_comments_number(), 'comments title', 'futura-social')), number_format_i18n(get_comments_number()) ); ?></h2>
    <ol class="comment-list" style="list-style:none; margin:0; padding:0">
      <?php
        wp_list_comments(array(
          'style' => 'ol',
          'avatar_size' => 40,
          'short_ping' => true,
          'walker' => null,
          'callback' => function ($comment, $args, $depth) {
            $tag = 'li';
            ?>
            <<?php echo $tag; ?> id="comment-<?php comment_ID(); ?>" <?php comment_class('fs-comment'); ?> style="border-top:1px solid var(--fs-border); padding:14px 0">
              <div class="fs-comment-inner" style="display:flex; gap:12px; align-items:flex-start">
                <div class="fs-comment-avatar"><?php echo get_avatar($comment, 40); ?></div>
                <div class="fs-comment-body" style="flex:1">
                  <div class="fs-card-meta" style="display:flex; gap:8px; align-items:center">
                    <strong><?php comment_author_link(); ?></strong>
                    <span>•</span>
                    <a href="<?php echo esc_url( get_comment_link($comment->comment_ID) ); ?>" class="fs-card-meta"><?php printf( esc_html__('%1$s at %2$s', 'futura-social'), get_comment_date(), get_comment_time() ); ?></a>
                  </div>
                  <div class="fs-comment-content">
                    <?php if ($comment->comment_approved == '0') : ?>
                      <em class="fs-card-meta"><?php esc_html_e('Your comment is awaiting moderation.', 'futura-social'); ?></em>
                    <?php endif; ?>
                    <?php comment_text(); ?>
                  </div>
                  <div class="fs-comment-actions mt-2">
                    <?php comment_reply_link(array_merge($args, array('reply_text' => esc_html__('Reply','futura-social'), 'depth' => $depth, 'max_depth' => $args['max_depth']))); ?>
                    <?php edit_comment_link(esc_html__('Edit','futura-social'), ' • '); ?>
                  </div>
                </div>
              </div>
            </<?php echo $tag; ?>>
            <?php
          }
        ));
      ?>
    </ol>
    <div class="fs-pagination mt-3">
      <?php paginate_comments_links(); ?>
    </div>
  <?php endif; ?>

  <?php if (comments_open()) : ?>
    <div id="respond" class="mt-4">
      <?php
        comment_form(array(
          'class_form' => 'fs-comment-form',
          'title_reply' => esc_html__('Leave a comment', 'futura-social'),
          'title_reply_before' => '<h3 class="mb-3">',
          'title_reply_after' => '</h3>',
          'class_submit' => 'fs-btn',
          'comment_field' => '<p class="comment-form-comment"><label class="screen-reader-text" for="comment">' . esc_html__('Comment', 'futura-social') . '</label><textarea id="comment" name="comment" cols="45" rows="6" required></textarea></p>',
        ));
      ?>
    </div>
  <?php endif; ?>
</section>

