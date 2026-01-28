#!/bin/bash

echo "========================================"
echo "  Starting Development Server"
echo "========================================"
echo ""
echo "Starting PHP built-in server on http://localhost:8000"
echo "Press Ctrl+C to stop the server"
echo ""

# Open browser (Linux/Mac)
if command -v xdg-open &> /dev/null; then
    (sleep 2 && xdg-open http://localhost:8000) &
elif command -v open &> /dev/null; then
    (sleep 2 && open http://localhost:8000) &
fi

php -S localhost:8000 -t public
