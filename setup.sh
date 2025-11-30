#!/bin/bash

# Setup script for the Forum application

echo "Setting up Forum..."

# Ensure permissions
chmod 755 .
chmod 644 *.php *.css *.js

# Create database file if it doesn't exist and set permissions
if [ ! -f forum.db ]; then
    touch forum.db
    echo "Created forum.db"
fi

# Make sure the web server can write to the database directory and file
# Assuming standard www-data user for many setups, but for this local dev env,
# we just ensure it's writable by the current user and potentially others if needed.
chmod 777 forum.db
chmod 777 .

echo "Setup complete. You can now run the application."
echo "If running locally with PHP built-in server:"
echo "php -S localhost:8000"
