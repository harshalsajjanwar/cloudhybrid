#!/bin/bash
# ============================================================
# Provisions the on-prem Ubuntu Server (VirtualBox/VMware)
# as the application host: installs Apache, PHP, AWS CLI,
# Composer, pulls dependencies, and enables the vhost.
# Run with sudo on a fresh Ubuntu Server 22.04/24.04.
# ============================================================
set -e

echo "Updating packages..."
apt-get update && apt-get upgrade -y

echo "Installing Apache, PHP, and required extensions..."
apt-get install -y apache2 php php-mysql php-curl php-mbstring php-xml \
    unzip curl libapache2-mod-php

echo "Enabling Apache rewrite module..."
a2enmod rewrite

echo "Installing Composer (for AWS SDK for PHP)..."
curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

echo "Installing AWS CLI v2..."
curl "https://awscli.amazonaws.com/awscli-exe-linux-x86_64.zip" -o "awscliv2.zip"
unzip -q awscliv2.zip && ./aws/install
rm -rf awscliv2.zip aws/

echo "Deploying app files to /var/www/student-management-system ..."
mkdir -p /var/www/student-management-system
cp -r ../* /var/www/student-management-system/
cd /var/www/student-management-system
composer install --no-dev --optimize-autoloader

echo "Setting permissions..."
chown -R www-data:www-data /var/www/student-management-system

echo "Enabling site vhost..."
cp deployment/apache-vhost.conf /etc/apache2/sites-available/student-app.conf
a2ensite student-app
a2dissite 000-default.conf
systemctl reload apache2

echo ""
echo "Deployment complete."
echo "1. Run 'aws configure' to set your AWS credentials for S3 access."
echo "2. Copy .env.example to .env and fill in DB_HOST (RDS endpoint) and S3_BUCKET."
echo "3. Load the schema: mysql -h <RDS_ENDPOINT> -u admin -p < database/schema.sql"
