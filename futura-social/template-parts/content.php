<?php
/**
 * Default content card
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class('fs-card fs-col-4'); ?>>
  <?php if (has_post_thumbnail()) : ?>
    <div class="fs-card-media">
      <a href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
        <?php the_post_thumbnail('large'); ?>
      </a>
    </div>
  <?php endif; ?>
  <div class="fs-card-body">
    <div class="fs-card-meta"><?php echo esc_html( get_the_date() ); ?></div>
    <h3 class="fs-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
    <p><?php echo wp_kses_post( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
    <div class="fs-card-actions mt-3">
      <a class="fs-btn-ghost" href="<?php the_permalink(); ?>"><?php esc_html_e('Read', 'futura-social'); ?></a>
      <?php if ( comments_open() ) : ?>
        <a class="fs-btn-ghost" href="<?php comments_link(); ?>">
          <?php comments_number( esc_html__('No Comments', 'futura-social'), esc_html__('1 Comment', 'futura-social'), esc_html__('% Comments', 'futura-social') ); ?>
        </a>
      <?php endif; ?>
    </div>
  </div>
</article>

