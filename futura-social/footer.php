<?php
/**
 * Footer template
 */
?>
</main>
<footer class="fs-footer">
  <div class="fs-container fs-footer-inner">
    <p>&copy; <?php echo esc_html( date('Y') ); ?> <?php bloginfo('name'); ?></p>
    <nav class="fs-footer-nav">
      <?php
        wp_nav_menu(array(
          'theme_location' => 'user',
          'container' => false,
          'fallback_cb' => false,
        ));
      ?>
    </nav>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>

