# Installation Guide

## Quick Start
```bash
composer install
php public/index.php
```

## Requirements

- PHP 8.1+
- Composer
- Terminal with ANSI support

## Troubleshooting

**Colors not showing?**
- Windows: Use Windows Terminal or install ANSICON
- Mac/Linux: Should work out of the box

**Composer not found?**
```bash
# Install composer globally
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

**Tests failing?**
```bash
# Ensure PHPUnit is installed
composer update
./vendor/bin/phpunit --version
```