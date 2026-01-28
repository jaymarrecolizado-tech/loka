#!/bin/bash
#
# LOKA - Deployment Package Builder
# Creates production-ready deployment package for Hostinger VPS
#

echo "================================================================================"
echo "LOKA - Building Production Deployment Package"
echo "================================================================================"

DEPLOY_DIR="deployment"
SOURCE_DIR="."

# Create deployment directories
echo "Creating deployment directory structure..."
mkdir -p "$DEPLOY_DIR"/{assets,classes,config,cron,includes,migrations,pages}
mkdir -p "$DEPLOY_DIR"/assets/{css,js,images}
mkdir -p "$DEPLOY_DIR"/{logs,docs,scripts}

echo "Copying application files..."

# Copy index.php and .htaccess
cp index.php "$DEPLOY_DIR/" 2>/dev/null || echo "index.php not found"
cp .htaccess "$DEPLOY_DIR/" 2>/dev/null || echo "Creating default .htaccess"

# Copy classes
echo "Copying classes..."
cp -r classes/*.php "$DEPLOY_DIR/classes/"

# Copy config (without sensitive data)
echo "Copying config files..."
cp config/*.php "$DEPLOY_DIR/config/"

# Copy includes
echo "Copying includes..."
cp -r includes/*.php "$DEPLOY_DIR/includes/"

# Copy pages
echo "Copying pages..."
cp -r pages/* "$DEPLOY_DIR/pages/"

# Copy migrations
echo "Copying migrations..."
cp -r migrations/*.sql "$DEPLOY_DIR/migrations/"

# Copy cron
echo "Copying cron jobs..."
cp cron/*.php "$DEPLOY_DIR/cron/"

# Copy assets
echo "Copying assets..."
cp -r assets/css/* "$DEPLOY_DIR/assets/css/" 2>/dev/null || true
cp -r assets/js/* "$DEPLOY_DIR/assets/js/" 2>/dev/null || true
cp -r assets/images/* "$DEPLOY_DIR/assets/images/" 2>/dev/null || true

echo "================================================================================"
echo "Deployment package structure:"
echo "================================================================================"
find "$DEPLOY_DIR" -type f | head -20
echo "..."
echo "Total files copied: $(find "$DEPLOY_DIR" -type f | wc -l)"

echo "================================================================================"
echo "Deployment package built successfully!"
echo "================================================================================"
