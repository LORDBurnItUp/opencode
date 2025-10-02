# WordPress & BuddyBoss Setup Guide

This guide will help you set up WordPress with BuddyBoss to work with the FuturePublish frontend application.

## 🎯 Overview

The FuturePublish app communicates with WordPress through REST APIs. You'll need to set up WordPress with specific plugins and configurations to enable all the social features.

## 📋 Prerequisites

- Hostinger Pro hosting account
- Domain name
- SSL certificate (usually included with Hostinger Pro)

## 🚀 Step 1: WordPress Installation

### Option A: Using Hostinger Control Panel
1. Log into your Hostinger control panel
2. Go to **Websites** → **Manage**
3. Click **Install WordPress**
4. Choose your domain and create admin credentials
5. Complete the WordPress installation

### Option B: Manual Installation
1. Download WordPress from wordpress.org
2. Upload files to your `public_html` directory
3. Create a MySQL database
4. Run the WordPress installation wizard

## 🔌 Step 2: Required Plugins

### Essential Plugins
Install these plugins in your WordPress admin:

#### 1. BuddyBoss Platform
- **Purpose**: Social features (groups, profiles, activity)
- **Download**: Available from BuddyBoss website
- **Cost**: Free with premium add-ons available
- **Setup**: Follow BuddyBoss installation guide

#### 2. JWT Authentication for WP-API
- **Purpose**: Secure API authentication
- **Download**: WordPress plugin repository
- **Setup**: 
  ```php
  // Add to wp-config.php
  define('JWT_AUTH_SECRET_KEY', 'your-secret-key-here');
  define('JWT_AUTH_CORS_ENABLE', true);
  ```

#### 3. Custom Post Type UI
- **Purpose**: Create custom post types for articles
- **Download**: WordPress plugin repository

#### 4. WP REST API Controller
- **Purpose**: Better control over REST API endpoints
- **Download**: WordPress plugin repository

## ⚙️ Step 3: WordPress Configuration

### 1. Enable REST API
Add to your `wp-config.php`:
```php
// Enable REST API
define('REST_REQUEST', true);

// Allow CORS for your frontend domain
header('Access-Control-Allow-Origin: https://yourdomain.com');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
```

### 2. Custom Post Type for Articles
Create a custom post type for articles with these settings:
- **Slug**: `articles`
- **Public**: Yes
- **REST API**: Yes
- **Supports**: Title, Editor, Author, Custom Fields, Comments

### 3. BuddyBoss Configuration
1. Go to **BuddyBoss** → **Settings**
2. Enable **Groups**
3. Enable **Profiles**
4. Configure **Activity Stream**
5. Set up **Notifications**

## 🔗 Step 4: API Endpoints Configuration

### WordPress REST API Base URL
```
https://your-wordpress-site.com/wp-json/wp/v2/
```

### BuddyBoss API Base URL
```
https://your-wordpress-site.com/wp-json/buddyboss/v1/
```

### Required Endpoints
Ensure these endpoints are accessible:
- `POST /wp-json/wp/v2/auth/login`
- `POST /wp-json/wp/v2/auth/register`
- `GET /wp-json/wp/v2/posts`
- `POST /wp-json/wp/v2/posts`
- `GET /wp-json/buddyboss/v1/groups`
- `GET /wp-json/buddyboss/v1/users`

## 🔒 Step 5: Security Configuration

### 1. JWT Secret Key
Generate a strong secret key:
```php
// In wp-config.php
define('JWT_AUTH_SECRET_KEY', 'your-256-bit-secret-key-here');
```

### 2. API Rate Limiting
Install a rate limiting plugin to prevent abuse:
- **WordPress API Rate Limiting**
- **WP Limit Login Attempts**

### 3. CORS Configuration
Add to your theme's `functions.php`:
```php
function add_cors_http_header(){
    header("Access-Control-Allow-Origin: https://yourdomain.com");
    header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Authorization");
}
add_action('init','add_cors_http_header');
```

## 📊 Step 6: Content Structure

### Custom Fields for Articles
Set up these custom fields using Advanced Custom Fields (ACF):
- `article_excerpt` - Article summary
- `article_cover_image` - Featured image URL
- `article_tags` - Article tags
- `article_category` - Article category
- `read_time` - Estimated reading time

### User Profile Fields
Configure BuddyBoss profile fields:
- `bio` - User biography
- `location` - User location
- `website` - User website
- `social_links` - Social media links

## 🎨 Step 7: Theme Configuration

### Recommended Theme
Use a lightweight theme that doesn't interfere with the API:
- **Twenty Twenty-Four** (WordPress default)
- **Astra** (free version)
- **GeneratePress** (free version)

### Custom CSS for API Responses
Add custom CSS to ensure proper JSON responses:
```css
/* Hide theme styling for API responses */
body.api-request {
    background: none !important;
    color: inherit !important;
}
```

## 🧪 Step 8: Testing

### Test API Endpoints
Use tools like Postman or curl to test:

```bash
# Test authentication
curl -X POST https://your-site.com/wp-json/wp/v2/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","password":"password"}'

# Test posts endpoint
curl -X GET https://your-site.com/wp-json/wp/v2/posts
```

### Test BuddyBoss Endpoints
```bash
# Test groups endpoint
curl -X GET https://your-site.com/wp-json/buddyboss/v1/groups
```

## 🚀 Step 9: Production Deployment

### 1. Update Environment Variables
In your React app's `.env` file:
```env
VITE_API_BASE_URL=https://your-wordpress-site.com/wp-json/wp/v2
VITE_BUDDYBOSS_API_URL=https://your-wordpress-site.com/wp-json/buddyboss/v1
```

### 2. Build and Deploy Frontend
```bash
npm run build
# Upload dist folder to your hosting
```

### 3. Configure Domain
- Point your main domain to the React app
- Use a subdomain (api.yourdomain.com) for WordPress

## 🔧 Troubleshooting

### Common Issues

#### CORS Errors
- Ensure CORS headers are properly set
- Check that your domain is whitelisted
- Verify HTTPS is enabled

#### Authentication Issues
- Check JWT secret key configuration
- Ensure user roles have proper permissions
- Verify API endpoints are accessible

#### BuddyBoss Issues
- Ensure BuddyBoss is properly activated
- Check component settings
- Verify database tables are created

### Debug Mode
Enable WordPress debug mode:
```php
// In wp-config.php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

## 📚 Additional Resources

- [WordPress REST API Handbook](https://developer.wordpress.org/rest-api/)
- [BuddyBoss Documentation](https://www.buddyboss.com/resources/)
- [JWT Authentication Guide](https://github.com/Tmeister/wp-api-jwt-auth)

## 🆘 Support

If you encounter issues:
1. Check WordPress error logs
2. Test API endpoints individually
3. Verify plugin configurations
4. Contact BuddyBoss support if needed

---

This setup will provide a robust backend for your FuturePublish application with full social features and content management capabilities.