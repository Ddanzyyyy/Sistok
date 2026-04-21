@echo off
REM Create SiStok views directory structure

cd /d c:\laragon\www\Velzone-Admin\resources\views

mkdir sistok
cd sistok

mkdir products
mkdir categories
mkdir stock
mkdir purchase-orders
mkdir sales
mkdir suppliers
mkdir customers
mkdir reports

echo.
echo Directory structure created successfully!
echo.
echo Verifying structure:
dir /b

cd ..
echo.
echo Full directory listing:
tree sistok /f 2>nul || dir sistok /s /b
