<?php
/**
 * Sidebar template
 * @package neonpress
 */
if (!defined('ABSPATH')) { exit; }

if (!is_active_sidebar('sidebar-1')) {
  return;
}
?>
<aside id="secondary" class="widget-area" role="complementary">
  <?php dynamic_sidebar('sidebar-1'); ?>
  <?php if (function_exists('bp_core_get_directory_page_ids')): ?>
    <div class="np-article" style="margin-top:16px;">
      <h3><?php esc_html_e('Community', 'neonpress'); ?></h3>
      <ul style="list-style:none;padding:0;margin:0;display:grid;gap:8px;">
        <li><a href="<?php echo esc_url(bp_get_directory_permalink('members')); ?>"><?php esc_html_e('Members', 'neonpress'); ?></a></li>
        <?php if (bp_is_active('groups')): ?>
          <li><a href="<?php echo esc_url(bp_get_directory_permalink('groups')); ?>"><?php esc_html_e('Groups', 'neonpress'); ?></a></li>
        <?php endif; ?>
        <?php if (bp_is_active('activity')): ?>
          <li><a href="<?php echo esc_url(bp_get_activity_directory_permalink()); ?>"><?php esc_html_e('Activity', 'neonpress'); ?></a></li>
        <?php endif; ?>
      </ul>
    </div>
  <?php endif; ?>
</aside>

