@echo off
cd /d c:\xampp\htdocs\edusmartify\backend
php artisan serve --host=127.0.0.1 --port=8000 > c:\xampp\htdocs\edusmartify\backend\server-output.log 2>&1
