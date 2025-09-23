#!/bin/bash

echo "Creating required Laravel directories..."

# Create storage directories
mkdir -p storage/framework/cache/data
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
mkdir -p storage/logs
mkdir -p storage/app/public
mkdir -p storage/app/private
mkdir -p bootstrap/cache

# Set permissions
echo "Setting permissions..."
chmod -R 775 storage
chmod -R 775 bootstrap/cache

# Create .gitignore files to preserve directories
echo "*" > storage/framework/cache/data/.gitignore
echo "!.gitignore" >> storage/framework/cache/data/.gitignore

echo "*" > storage/framework/sessions/.gitignore
echo "!.gitignore" >> storage/framework/sessions/.gitignore

echo "*" > storage/framework/views/.gitignore
echo "!.gitignore" >> storage/framework/views/.gitignore

echo "*" > storage/logs/.gitignore
echo "!.gitignore" >> storage/logs/.gitignore

echo "Directories created successfully!"
echo ""
echo "You can now run:"
echo "  php artisan key:generate"
echo "  php artisan migrate --force"
echo "  php artisan optimize"