#!/bin/bash

# Start PHP-FPM in the background
echo "Starting PHP-FPM..."
php-fpm -F &

# Start Vite dev server in the background
echo "Starting Vite dev server..."
npm run dev &

# Wait for both services
echo "Both services are running..."
echo "PHP-FPM on port 9000"
echo "Vite dev server on port 5173"
echo "Nginx will proxy requests from port 5000"
echo "----------------------------------------"
echo "Visit http://localhost:5000 for Laravel + Vue with HMR"

# Keep the container running
wait
