<?php
/**
 * Footer template
 *
 * @package neonpress
 */
if (!defined('ABSPATH')) { exit; }
?>
  </div><!-- .container -->
</main>

<footer class="np-footer" role="contentinfo" style="padding:24px 0;border-top:1px solid rgba(124,58,237,.2);background:rgba(11,14,30,.5);">
  <div class="container" style="display:flex;justify-content:space-between;gap:20px;flex-wrap:wrap;align-items:center;">
    <div>&copy; <?php echo esc_html(date('Y')); ?> <?php bloginfo('name'); ?>. <?php esc_html_e('All rights reserved.', 'neonpress'); ?></div>
    <nav aria-label="Footer">
      <?php
        wp_nav_menu([
          'theme_location' => 'footer',
          'container' => false,
          'menu_class' => 'menu',
          'fallback_cb' => false,
          'depth' => 1,
        ]);
      ?>
    </nav>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>

