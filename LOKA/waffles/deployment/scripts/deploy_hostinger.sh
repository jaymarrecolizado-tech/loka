#!/bin/bash
#
# LOKA - Hostinger VPS Deployment Script
# Run this script after uploading files to your Hostinger VPS
#

echo "================================================================================"
echo "LOKA Fleet Management - Hostinger VPS Deployment"
echo "================================================================================"
echo ""

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Check if running as root
if [ "$EUID" -eq 0 ]; then
    echo -e "${RED}ERROR: Do not run this script as root${NC}"
    echo "Run as the user that owns the web directory"
    exit 1
fi

# Get current directory
DEPLOY_DIR=$(pwd)
echo "Deployment directory: $DEPLOY_DIR"
echo ""

# Step 1: Set up .env file
echo "================================================================================"
echo "Step 1: Environment Configuration"
echo "================================================================================"

if [ ! -f .env ]; then
    if [ -f .env.example ]; then
        cp .env.example .env
        echo -e "${GREEN}✓${NC} Created .env from .env.example"
        echo -e "${YELLOW}⚠ IMPORTANT: Edit .env with your production values!${NC}"
        echo ""
        echo "Required configuration:"
        echo "  - DB_HOST (usually: localhost)"
        echo "  - DB_NAME (from Hostinger control panel)"
        echo "  - DB_USER (from Hostinger control panel)"
        echo "  - DB_PASSWORD (from Hostinger control panel)"
        echo "  - SITE_URL (https://yourdomain.com/LOKA)"
        echo "  - SMTP_USER (your Gmail)"
        echo "  - SMTP_PASSWORD (Gmail App Password)"
        echo ""
        read -p "Press Enter after editing .env to continue..."
    else
        echo -e "${RED}ERROR: .env.example not found${NC}"
        exit 1
    fi
else
    echo -e "${GREEN}✓${NC} .env file already exists"
fi

# Set proper permissions
chmod 600 .env
echo -e "${GREEN}✓${NC} Set .env permissions to 600"

# Step 2: Set up directories
echo ""
echo "================================================================================"
echo "Step 2: Directory Setup"
echo "================================================================================"

# Create logs directory if it doesn't exist
if [ ! -d logs ]; then
    mkdir -p logs
    echo -e "${GREEN}✓${NC} Created logs directory"
fi

# Set permissions for writable directories
chmod 755 logs
echo -e "${GREEN}✓${NC} Set logs directory permissions to 755"

# Ensure assets directories exist
for dir in assets/css assets/js assets/images; do
    if [ ! -d "$dir" ]; then
        mkdir -p "$dir"
    fi
    chmod 755 "$dir"
done
echo -e "${GREEN}✓${NC} Set assets directory permissions to 755"

# Step 3: Set file permissions
echo ""
echo "================================================================================"
echo "Step 3: File Permissions"
echo "================================================================================"

# Set PHP files to 644
find . -type f -name "*.php" -exec chmod 644 {} \;
echo -e "${GREEN}✓${NC} Set PHP files to 644"

# Set assets to 644
find assets -type f -exec chmod 644 {} \;
echo -e "${GREEN}✓${NC} Set asset files to 644"

# Set directories to 755
find . -type d -exec chmod 755 {} \;
echo -e "${GREEN}✓${NC} Set directories to 755"

# Step 4: Database Setup
echo ""
echo "================================================================================"
echo "Step 4: Database Configuration"
echo "================================================================================"

# Load environment variables
if [ -f .env ]; then
    export $(cat .env | grep -v '^#' | xargs)
    echo "Database host: $DB_HOST"
    echo "Database name: $DB_NAME"
    echo "Database user: $DB_USER"
    echo ""
else
    echo -e "${RED}ERROR: .env file not found${NC}"
    exit 1
fi

# Test database connection
echo "Testing database connection..."
php -r "
    try {
        \$pdo = new PDO('mysql:host=$DB_HOST;charset=utf8mb4', '$DB_USER', '$DB_PASSWORD');
        \$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo 'Database connection successful!\n';
    } catch (PDOException \$e) {
        echo 'ERROR: ' . \$e->getMessage() . '\n';
        exit(1);
    }
"

if [ $? -eq 0 ]; then
    echo -e "${GREEN}✓${NC} Database connection successful"
else
    echo -e "${RED}ERROR: Database connection failed${NC}"
    echo "Please check your .env configuration"
    exit 1
fi

# Check if database exists
echo "Checking if database exists..."
DB_EXISTS=$(mysql -h "$DB_HOST" -u "$DB_USER" -p"$DB_PASSWORD" -e "SHOW DATABASES LIKE '$DB_NAME'" 2>/dev/null | grep "$DB_NAME")

if [ -z "$DB_EXISTS" ]; then
    echo -e "${YELLOW}⚠ Database does not exist. Creating...${NC}"
    mysql -h "$DB_HOST" -u "$DB_USER" -p"$DB_PASSWORD" -e "CREATE DATABASE $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
    echo -e "${GREEN}✓${NC} Database created"
else
    echo -e "${GREEN}✓${NC} Database exists"
fi

# Run migrations
echo ""
echo "================================================================================"
echo "Step 5: Running Database Migrations"
echo "================================================================================"

for migration in migrations/*.sql; do
    if [ -f "$migration" ]; then
        migration_name=$(basename "$migration")
        echo "Running migration: $migration_name"
        mysql -h "$DB_HOST" -u "$DB_USER" -p"$DB_PASSWORD" "$DB_NAME" < "$migration"
        if [ $? -eq 0 ]; then
            echo -e "${GREEN}✓${NC} $migration_name completed"
        else
            echo -e "${RED}ERROR: $migration_name failed${NC}"
        fi
    fi
done

# Step 6: Cron Job Setup
echo ""
echo "================================================================================"
echo "Step 6: Cron Job Setup"
echo "================================================================================"
echo "Setting up email queue processor..."
echo ""
echo "Add this cron job to Hostinger:"
echo "  Frequency: Every 2 minutes"
echo "  Command: /usr/bin/php $(pwd)/cron/process_queue.php"
echo ""
echo "Or run this command to add it automatically:"
echo "  (crontab -l 2>/dev/null; echo \"*/2 * * * * /usr/bin/php $(pwd)/cron/process_queue.php\") | crontab -"

# Test cron job
echo ""
echo "Testing cron job..."
php cron/process_queue.php
echo -e "${GREEN}✓${NC} Cron job test completed"

# Step 7: SSL Certificate
echo ""
echo "================================================================================"
echo "Step 7: SSL Certificate"
echo "================================================================================"
echo "Ensure you have an SSL certificate installed for:"
echo "  - $SITE_URL"
echo ""
echo "Hostinger provides free SSL certificates."
echo "Check your Hostinger control panel > SSL/TLS"
echo ""

# Step 8: Final Verification
echo ""
echo "================================================================================"
echo "Step 8: Final Verification"
echo "================================================================================"

# Check PHP version
PHP_VERSION=$(php -r 'echo PHP_VERSION;' | cut -d. -f1,2)
echo "PHP version: $PHP_VERSION"

if [ "$(echo "$PHP_VERSION < 8.0" | bc)" -eq 1 ]; then
    echo -e "${YELLOW}⚠ WARNING: PHP version should be 8.0 or higher${NC}"
else
    echo -e "${GREEN}✓${NC} PHP version is compatible"
fi

# Check required extensions
REQUIRED_EXTENSIONS=("pdo" "pdo_mysql" "mbstring" "json" "session")
for ext in "${REQUIRED_EXTENSIONS[@]}"; do
    if php -r "exit(extension_loaded('$ext') ? 0 : 1);"; then
        echo -e "${GREEN}✓${NC} PHP extension '$ext' is installed"
    else
        echo -e "${RED}✗${NC} PHP extension '$ext' is missing"
    fi
done

# Summary
echo ""
echo "================================================================================"
echo "Deployment Complete!"
echo "================================================================================"
echo ""
echo "Next steps:"
echo "  1. Access your application at: $SITE_URL"
echo "  2. Create your first admin account (if not exists)"
echo "  3. Set up cron job in Hostinger control panel"
echo "  4. Monitor logs in the logs/ directory"
echo ""
echo "Important URLs:"
echo "  - Application: $SITE_URL"
echo "  - Login: $SITE_URL/?page=login"
echo "  - Dashboard: $SITE_URL/?page=dashboard"
echo ""
echo "Support files:"
echo "  - Documentation: docs/"
echo "  - Error logs: logs/error.log"
echo "  - Security logs: Database table 'security_logs'"
echo ""
