<?php
/**
 * Single post template
 */
get_header();
?>
<article <?php post_class('fs-col-12'); ?>>
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <header class="fs-hero">
      <div class="fs-container fs-hero-inner">
        <h1 class="fs-hero-title"><?php the_title(); ?></h1>
        <p class="fs-hero-sub fs-card-meta"><?php echo esc_html( get_the_date() ); ?> • <?php the_author_posts_link(); ?></p>
      </div>
    </header>
    <div class="fs-container">
      <div class="fs-card fs-col-12" style="padding:24px">
        <?php the_content(); ?>
      </div>
      <?php if ( comments_open() || get_comments_number() ) : ?>
        <div class="mt-4">
          <?php comments_template(); ?>
        </div>
      <?php endif; ?>
    </div>
  <?php endwhile; endif; ?>
</article>
<?php get_footer(); ?>

