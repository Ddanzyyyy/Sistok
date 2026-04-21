@echo off
echo Menjalankan SiStok Setup...
echo.
echo Step 1: Fresh migration and seeding...
cd c:\laragon\www\Velzone-Admin
php artisan migrate:fresh --seed --seeder=SistokSeeder
echo.
echo ✅ Setup selesai!
echo.
echo Akses aplikasi di: http://localhost:8000/sistok/dashboard
pause
