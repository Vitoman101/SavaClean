#!/bin/bash

# SavaClean Production Build Script
# This script creates a production-ready deployment package

set -e  # Exit on any error

echo "🚀 Starting SavaClean Production Build..."
echo "========================================"

# Colors for output
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${GREEN}✅ $1${NC}"
}

print_warning() {
    echo -e "${YELLOW}⚠️  $1${NC}"
}

print_error() {
    echo -e "${RED}❌ $1${NC}"
}

# Check if we're in the right directory
if [ ! -f "artisan" ]; then
    print_error "This script must be run from the Laravel project root directory!"
    exit 1
fi

# Step 1: Clear all caches first
echo ""
echo "🧹 Step 1: Clearing all caches..."
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear
print_status "All caches cleared"

# Step 2: Install PHP dependencies for production
echo ""
echo "📦 Step 2: Installing PHP dependencies (production)..."
composer install --optimize-autoloader --no-dev --no-interaction
print_status "PHP dependencies installed"

# Step 3: Remove Vite development files and build frontend assets  
echo ""
echo "🎨 Step 3: Building frontend assets..."

# Remove Vite hot file that causes production to use dev server
if [ -f "public/hot" ]; then
    rm -f public/hot
    echo "Removed Vite hot file"
fi

if [ -d "public/build" ]; then
    echo "Frontend assets already exist, skipping build..."
    print_status "Frontend assets already built"
else
    echo "Building fresh assets..."
    # Install all dependencies to build assets
    npm ci
    npm run build
    print_status "Frontend assets built"
    
    # Clean up node_modules since we don't need them in production
    echo "🧹 Cleaning up Node modules..."
    rm -rf node_modules
    print_status "Node modules cleaned up"
fi

# Step 4: Laravel optimization commands
echo ""
echo "⚡ Step 4: Optimizing Laravel..."

# Generate optimized caches FOR PRODUCTION
APP_ENV=production APP_DEBUG=false php artisan config:cache
APP_ENV=production APP_DEBUG=false php artisan route:cache
APP_ENV=production APP_DEBUG=false php artisan view:cache

print_status "Laravel optimized for production"

# Step 5: Create production zip file
echo ""
echo "📁 Step 5: Creating production deployment package..."

# Get current date for filename
DATE=$(date +%Y%m%d_%H%M%S)
FILENAME="savaclean-production-${DATE}.zip"

# Create zip excluding development files
zip -r "$FILENAME" . \
    -x "node_modules/*" \
    -x ".git/*" \
    -x "*.log" \
    -x ".env" \
    -x ".env.local" \
    -x ".env.*.local" \
    -x "storage/logs/*" \
    -x "tests/*" \
    -x "*.md" \
    -x ".gitignore" \
    -x ".gitattributes" \
    -x "webpack.mix.js" \
    -x "vite.config.js" \
    -x "tailwind.config.js" \
    -x "postcss.config.js" \
    -x "package-lock.json" \
    -x "yarn.lock" \
    -x ".editorconfig" \
    -x ".styleci.yml" \
    -x "phpunit.xml" \
    -x "_ide_helper.php" \
    -x "_ide_helper_models.php" \
    -x ".phpstorm.meta.php" \
    -x "build-production.sh" \
    -x "resources/views/vendor/laravel-exceptions/*" \
    -x "resources/views/vendor/collision/*" \
    > /dev/null

print_status "Production package created: $FILENAME"

# Get file size
FILESIZE=$(du -h "$FILENAME" | cut -f1)

echo ""
echo "🎉 Build Complete!"
echo "=================="
echo "📦 Package: $FILENAME"
echo "📏 Size: $FILESIZE"
echo ""
echo "📋 Next steps for deployment:"
echo "   1. Upload $FILENAME to your production server"
echo "   2. Extract the zip file"
echo "   3. Copy .env.example to .env and configure it"
echo "   4. Set proper file permissions (755 for directories, 644 for files)"
echo "   5. Run: php artisan key:generate"
echo "   6. Run: php artisan migrate --force (if needed)"
echo ""
print_warning "Remember to restore development dependencies later with: composer install"

echo "✨ Production build ready for deployment!"

# Step 6: Restore development environment
echo ""
echo "🔄 Step 6: Restoring development environment..."
composer install
print_status "Development dependencies restored"
