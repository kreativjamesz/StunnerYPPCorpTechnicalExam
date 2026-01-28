@echo off
echo ========================================
echo   Starting Development Server
echo ========================================
echo.
echo Starting PHP built-in server on http://localhost:8000
echo Press Ctrl+C to stop the server
echo.
echo Opening browser...
timeout /t 2 /nobreak >nul
start http://localhost:8000
echo.
php -S localhost:8000 -t public
