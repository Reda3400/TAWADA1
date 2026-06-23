#!/bin/bash
# TAWADA - Start Development Server
# Loads the SQLite PDO extension from /tmp

echo "🚀 Starting TAWADA development server..."

# Ensure SQLite extension is loaded
if [ ! -f /tmp/pdo_sqlite.so ]; then
    echo "📦 Setting up SQLite extension..."
    cp /tmp/sqlite-ext/usr/lib/php/20230831/pdo_sqlite.so /tmp/pdo_sqlite.so 2>/dev/null || true
    cp /tmp/sqlite-ext/usr/lib/php/20230831/sqlite3.so /tmp/sqlite3.so 2>/dev/null || true
fi

# Create custom PHP ini to load SQLite
mkdir -p /tmp/php-custom-conf.d
echo "extension=/tmp/pdo_sqlite.so" > /tmp/php-custom-conf.d/sqlite.ini
echo "extension=/tmp/sqlite3.so" >> /tmp/php-custom-conf.d/sqlite.ini

# Run migrations if needed
PHP_INI_SCAN_DIR=/etc/php/8.3/cli/conf.d:/tmp/php-custom-conf.d php artisan migrate --force 2>/dev/null || true

# Start the server
PHP_INI_SCAN_DIR=/etc/php/8.3/cli/conf.d:/tmp/php-custom-conf.d php artisan serve --host=127.0.0.1 --port=8000
