#!/bin/bash

# FuturePublish Deployment Script for Hostinger Pro
echo "🚀 Starting FuturePublish deployment..."

# Build the application
echo "📦 Building application..."
npm run build

if [ $? -ne 0 ]; then
    echo "❌ Build failed!"
    exit 1
fi

echo "✅ Build completed successfully!"

# Create deployment package
echo "📁 Creating deployment package..."
cd dist

# Create .htaccess for React Router
cat > .htaccess << EOF
Options -MultiViews
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteRule ^ index.html [QSA,L]
EOF

echo "📝 Created .htaccess for React Router"

# Create deployment info
cat > deployment-info.txt << EOF
FuturePublish Deployment
========================
Deployment Date: $(date)
Build Version: $(git rev-parse --short HEAD 2>/dev/null || echo "unknown")
Node Version: $(node --version)
NPM Version: $(npm --version)

Next Steps:
1. Upload all files to your Hostinger public_html directory
2. Configure your WordPress backend with BuddyBoss
3. Update environment variables for production
4. Test all functionality

WordPress Setup Required:
- Install BuddyBoss Platform plugin
- Configure JWT Authentication
- Set up custom post types
- Configure CORS for API access
EOF

echo "📋 Created deployment information"

echo "🎉 Deployment package ready!"
echo "📂 Upload the contents of the 'dist' folder to your Hostinger hosting"
echo "📖 Check deployment-info.txt for setup instructions"