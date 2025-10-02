## NeonPress Theme

Futuristic, high-tech WordPress theme with BuddyPress/BuddyBoss compatibility designed for article publishing and community features.

### Features
- **Modern neon aesthetic**: responsive, accessible, dark, futuristic UI
- **Community-ready**: BuddyPress/BuddyBoss base styles for members, groups, activity
- **Auth UX**: Login modal and `[neonpress_login]` shortcode
- **Core templates**: front page, single, page, comments, archives, search, 404

### Installation (Local)
1. Place the `neonpress` folder into `wp-content/themes/` of your WordPress install.
2. Activate the theme in Appearance → Themes.
3. (Optional) Set a static homepage and a posts page in Settings → Reading.
4. Install plugins as needed:
   - BuddyPress or BuddyBoss Platform
   - Classic Widgets (optional)
   - Any SEO/caching plugins you prefer

### Hostinger Pro Hosting Deployment
1. Ensure your WordPress site is active on Hostinger Pro (via Auto‑Installer or existing).
2. Upload the `neonpress` theme folder to `public_html/wp-content/themes/` using:
   - hPanel → Files → File Manager, or
   - SFTP with Hostinger credentials
3. Log into your WordPress Dashboard → Appearance → Themes → Activate NeonPress.
4. Go to Settings → Permalinks → select “Post name” → Save.
5. If using BuddyPress/BuddyBoss:
   - Install and activate the plugin(s)
   - Run setup wizard; enable components (Members, Groups, Activity, Messaging) as needed
   - Assign directory pages in Settings → BuddyPress → Pages
6. Create menus and assign to `Primary` and `Footer` under Appearance → Menus.
7. Add widgets to `Primary Sidebar` under Appearance → Widgets (optional).

### Customization
- **Colors and radii**: see `assets/css/neon.css` `:root` variables.
- **Logo**: update the SVG in `functions.php` (`neonpress_icon('logo')`) or swap to an image in `header.php`.
- **Style overrides**: add rules to `style.css` or enqueue an additional stylesheet.

### Shortcodes
- `[neonpress_login]` renders a login panel (shows account links if logged in).

### Notes
- Comments use WordPress core. Profiles, groups, and activity stream are provided by BuddyPress/BuddyBoss.
- This theme is intentionally minimal in PHP and heavy on modern UI.

### License
GPL-2.0-or-later. Use and extend freely.