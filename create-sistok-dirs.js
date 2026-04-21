const fs = require('fs');
const path = require('path');

const basePath = 'c:\\laragon\\www\\Velzone-Admin\\resources\\views\\sistok';
const subDirs = [
    'products',
    'categories', 
    'stock',
    'purchase-orders',
    'sales',
    'suppliers',
    'customers',
    'reports'
];

// Create all directories
subDirs.forEach(dir => {
    const fullPath = path.join(basePath, dir);
    if (!fs.existsSync(fullPath)) {
        fs.mkdirSync(fullPath, { recursive: true });
        console.log(`✓ Created: ${dir}`);
    }
});

console.log('\n✓ All directories created successfully!');

// Verify structure
console.log('\nVerifying directory structure:');
console.log(`Base: ${basePath}`);

const dirs = fs.readdirSync(basePath);
console.log(`\nSubdirectories (${dirs.length} found):`);
dirs.forEach(dir => {
    console.log(`  ├── ${dir}`);
});
