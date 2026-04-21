@echo off
REM SiStok Setup Script for Windows

echo.
echo ====================================
echo SiStok - Setup Wizard (Windows)
echo ====================================
echo.

REM Step 1: Create folder structure
echo Creating folder structure...
if not exist resources\views\sistok mkdir resources\views\sistok
if not exist resources\views\sistok\products mkdir resources\views\sistok\products
if not exist resources\views\sistok\categories mkdir resources\views\sistok\categories
if not exist resources\views\sistok\stock mkdir resources\views\sistok\stock
if not exist resources\views\sistok\purchase-orders mkdir resources\views\sistok\purchase-orders
if not exist resources\views\sistok\sales mkdir resources\views\sistok\sales
if not exist resources\views\sistok\suppliers mkdir resources\views\sistok\suppliers
if not exist resources\views\sistok\customers mkdir resources\views\sistok\customers
if not exist resources\views\sistok\reports mkdir resources\views\sistok\reports

echo. Folder structure created
echo.

REM Step 2: Run Migrations
echo Step 1: Running Migrations...
php artisan migrate --force

if errorlevel 1 (
    echo Migration failed!
    pause
    exit /b 1
)
echo Migrations completed successfully
echo.

REM Step 3: Seed Database
echo Step 2: Seeding Database with Sample Data...
php artisan db:seed --class=SistokSeeder

if errorlevel 1 (
    echo Warning: Seeding encountered an issue, but continuing...
)
echo Database seeded
echo.

REM Step 4: Clear cache
echo Step 3: Clearing Cache...
php artisan config:cache
php artisan route:cache
php artisan cache:clear

echo Cache cleared
echo.

echo ====================================
echo Success! SiStok Setup Complete!
echo ====================================
echo.
echo Next steps:
echo 1. Run: php artisan serve
echo 2. Visit: http://localhost:8000/sistok/dashboard
echo 3. Login with sample user (if created)
echo.
echo For more info, see SISTOK_README.md
echo ====================================
echo.
pause
