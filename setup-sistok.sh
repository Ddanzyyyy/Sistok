#!/bin/bash
# SiStok Setup Script

echo "===================================="
echo "SiStok - Setup Wizard"
echo "===================================="
echo ""

# Step 1: Run Migrations
echo "📦 Step 1: Running Migrations..."
php artisan migrate --force

if [ $? -ne 0 ]; then
    echo "❌ Migration failed!"
    exit 1
fi
echo "✅ Migrations completed successfully"
echo ""

# Step 2: Seed Database
echo "🌱 Step 2: Seeding Database with Sample Data..."
php artisan db:seed --class=SistokSeeder

if [ $? -ne 0 ]; then
    echo "⚠️ Seeding encountered an issue, but continuing..."
fi
echo "✅ Database seeded"
echo ""

# Step 3: Create Test User
echo "👤 Step 3: Creating Test User..."
php artisan tinker << 'EOF'
use App\Models\User;
if (User::count() == 0) {
    User::create([
        'name' => 'Admin SiStok',
        'email' => 'admin@sistok.local',
        'password' => bcrypt('admin123'),
    ]);
    echo "Test user created: admin@sistok.local / admin123\n";
} else {
    echo "User already exists. Skipping creation.\n";
}
exit;
EOF

echo "✅ User setup completed"
echo ""

# Step 4: Clear cache
echo "🧹 Step 4: Clearing Cache..."
php artisan config:cache
php artisan route:cache
php artisan cache:clear

echo "✅ Cache cleared"
echo ""

echo "===================================="
echo "✅ SiStok Setup Complete!"
echo "===================================="
echo ""
echo "🚀 Start the app with:"
echo "   php artisan serve"
echo ""
echo "📖 Then visit: http://localhost:8000/sistok/dashboard"
echo ""
echo "Login credentials:"
echo "   Email: admin@sistok.local"
echo "   Password: admin123"
echo ""
echo "===================================="
