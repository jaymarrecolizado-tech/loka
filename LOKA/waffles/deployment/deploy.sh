#!/bin/bash
#
# LOKA - Secure Deployment Script for Hostinger VPS
# 
# This script will help you deploy LOKA to your Hostinger VPS
# Run this on your LOCAL COMPUTER (NOT on the server)
#
# Usage: chmod +x deploy.sh && ./deploy.sh
#

echo "================================================================================"
echo "LOKA Fleet Management - Secure Deployment Wizard"
echo "================================================================================"
echo ""

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Step 1: SSH Credentials
echo "================================================================================"
echo "STEP 1: SSH Connection Details"
echo "================================================================================"
echo ""
echo "Please enter your Hostinger VPS SSH credentials:"
echo "(These will ONLY be stored in memory for this session)"
echo ""

read -p "SSH Host (VPS IP address): " SSH_HOST
read -p "SSH Username: " SSH_USER
read -sp "SSH Password: " SSH_PASSWORD
echo ""

# Step 2: Domain Information
echo "================================================================================"
echo "STEP 2: Domain Configuration"
echo "================================================================================"
echo ""
read -p "Domain Name (e.g., yourdomain.com): " DOMAIN_NAME
read -p "Subdirectory (e.g., LOKA, or press Enter for root): " SUBDIRECTORY

if [ -z "$SUBDIRECTORY" ]; then
    FULL_PATH="/var/www/html"
    FULL_URL="https://$DOMAIN_NAME"
    APP_URL=""
else
    FULL_PATH="/var/www/html/$SUBDIRECTORY"
    FULL_URL="https://$DOMAIN_NAME/$SUBDIRECTORY"
    APP_URL="/$SUBDIRECTORY"
fi

echo ""
echo -e "${GREEN}✓${NC} Application will be deployed to: $FULL_PATH"
echo -e "${GREEN}✓${NC} Application URL: $FULL_URL"
echo ""

# Step 3: Database Credentials
echo "================================================================================"
echo "STEP 3: Database Configuration"
echo "================================================================================"
echo ""
echo "Get these credentials from Hostinger Control Panel > Databases > MySQL Databases"
echo ""

read -p "Database Host (usually localhost): " DB_HOST
read -p "Database Name: " DB_NAME
read -p "Database Username: " DB_USER
read -sp "Database Password: " DB_PASSWORD
echo ""

# Step 4: Email Configuration
echo "================================================================================"
echo "STEP 4: Email Configuration (Gmail SMTP)"
echo "================================================================================"
echo ""
echo "Get Gmail App Password from: https://myaccount.google.com/apppasswords"
echo ""

read -p "Gmail Email Address: " SMTP_USER
read -sp "Gmail App Password (16 characters, NOT your password): " SMTP_PASSWORD
echo ""

# Step 5: Confirm Deployment
echo "================================================================================"
echo "STEP 5: Deployment Summary"
echo "================================================================================"
echo ""
echo "SSH Connection:"
echo "  Host: $SSH_HOST"
echo "  User: $SSH_USER"
echo ""
echo "Domain:"
echo "  Domain: $DOMAIN_NAME"
echo "  Subdirectory: ${SUBDIRECTORY:-root}"
echo "  Full URL: $FULL_URL"
echo ""
echo "Database:"
echo "  Host: $DB_HOST"
echo "  Name: $DB_NAME"
echo "  User: $DB_USER"
echo ""
echo "Email:"
echo "  SMTP: smtp.gmail.com:587"
echo "  From: $SMTP_USER"
echo ""
echo "Server Path: $FULL_PATH"
echo ""

read -p "Continue with deployment? (y/n): " CONFIRM

if [ "$CONFIRM" != "y" ] && [ "$CONFIRM" != "Y" ]; then
    echo -e "${RED}Deployment cancelled.${NC}"
    exit 0
fi

echo ""
echo -e "${GREEN}Starting deployment...${NC}"
echo ""

# Create temporary deployment script
TEMP_SCRIPT=$(mktemp)

cat > "$TEMP_SCRIPT" << 'DEPLOYMENT_SCRIPT'
#!/bin/bash

# Deployment script that will run on the remote server

set -e

# Variables passed from local script
SSH_HOST="$1"
SSH_USER="$2"
FULL_PATH="$3"
DB_NAME="$4"
DB_USER="$5"
DB_PASSWORD="$6"
APP_URL="$7"
FULL_URL="$8"
DOMAIN_NAME="$9"
SMTP_USER="$10"
SMTP_PASSWORD="$11"

echo "======================================================================"
echo "LOKA - Server-Side Deployment"
echo "======================================================================"
echo ""

# Create deployment directory if it doesn't exist
echo "Creating deployment directory..."
mkdir -p "$FULL_PATH"
echo "✓ Deployment directory ready"

# Navigate to deployment directory
cd "$FULL_PATH"

# Create subdirectories
echo "Creating directory structure..."
mkdir -p {assets/css,assets/js,assets/images,classes,config,cron,includes,migrations,pages,scripts,docs,logs}
echo "✓ Directory structure created"

# Create .env file
echo "Creating .env file..."
cat > .env << 'EOF'
APP_ENV=production

DB_HOST=localhost
DB_NAME=$DB_NAME
DB_USER=$DB_USER
DB_PASSWORD=$DB_PASSWORD

APP_URL=$APP_URL
SITE_URL=$FULL_URL

SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_ENCRYPTION=tls
SMTP_USER=$SMTP_USER
SMTP_PASSWORD=$SMTP_PASSWORD
SMTP_FROM_NAME=LOKA Fleet Management
SMTP_FROM_EMAIL=$SMTP_USER
EOF

echo "✓ .env file created"

# Set .env permissions
chmod 600 .env
echo "✓ .env permissions set to 600"

# Create .htaccess file
echo "Creating .htaccess file..."
cat > .htaccess << 'EOF'
# LOKA Fleet Management - Apache Configuration

<IfModule mod_rewrite.c>
    RewriteEngine On
    
    # Redirect HTTP to HTTPS
    RewriteCond %{HTTPS} off
    RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
    
    # Front controller
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ index.php?page=$1 [L,QSA]
</IfModule>

# Security headers
<IfModule mod_headers.c>
    Header set X-Content-Type-Options "nosniff"
    Header set X-Frame-Options "SAMEORIGIN"
    Header set X-XSS-Protection "1; mode=block"
</IfModule>

# Protect sensitive files
<FilesMatch "^\.">
    Order allow,deny
    Deny from all
</FilesMatch>

<FilesMatch "^\.(env|log|sql)$">
    Order allow,deny
    Deny from all
</FilesMatch>
EOF

echo "✓ .htaccess file created"

echo ""
echo "======================================================================"
echo "Server-Side Setup Complete"
echo "======================================================================"
echo ""
echo "Next Steps:"
echo "  1. Upload all files from deployment/ folder to: $FULL_PATH"
echo "  2. Run: php scripts/migrate_database.php"
echo "  3. Set up cron job"
echo "  4. Access application at: $FULL_URL"
echo ""

DEPLOYMENT_SCRIPT

# Execute deployment script on remote server
echo "Executing deployment script on remote server..."
echo ""

# Use sshpass if available, otherwise prompt for password
if command -v sshpass &> /dev/null; then
    sshpass -p "$SSH_PASSWORD" ssh -o StrictHostKeyChecking=no "$SSH_USER@$SSH_HOST" "bash -s" < "$TEMP_SCRIPT"
else
    echo -e "${YELLOW}sshpass not found. You will need to enter password for each SSH command.${NC}"
    echo ""
    
    scp -r deployment/* "$SSH_USER@$SSH_HOST:$FULL_PATH/"
    
    ssh "$SSH_USER@$SSH_HOST" "cd $FULL_PATH && bash -s" < "$TEMP_SCRIPT"
fi

# Clean up
rm "$TEMP_SCRIPT"

echo ""
echo "================================================================================"
echo "Deployment Complete!"
echo "================================================================================"
echo ""
echo "Files uploaded to: $SSH_USER@$SSH_HOST:$FULL_PATH"
echo ""
echo "Next Steps:"
echo "  1. SSH into server: ssh $SSH_USER@$SSH_HOST"
echo "  2. Navigate to: cd $FULL_PATH"
echo "  3. Run migrations: php scripts/migrate_database.php"
echo "  4. Set up cron job in Hostinger control panel"
echo "  5. Access application: $FULL_URL"
echo ""
echo -e "${BLUE}IMPORTANT: Set up your first admin account by registering at: $FULL_URL/?page=login${NC}"
echo "Then, access your database and set role='admin' for your user."
echo ""
