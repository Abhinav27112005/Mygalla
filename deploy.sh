#!/bin/bash

# Deploy script for Railway/Render
echo "🚀 Starting deployment..."

# Install dependencies
echo "📦 Installing Composer dependencies..."
composer install --no-dev --optimize-autoloader

# Create uploads directory if it doesn't exist
echo "📁 Creating uploads directory..."
mkdir -p uploads

# Set permissions
echo "🔒 Setting permissions..."
chmod 755 uploads

echo "✅ Deployment complete!"
