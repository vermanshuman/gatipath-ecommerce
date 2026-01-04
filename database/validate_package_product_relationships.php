<?php

/**
 * Validation Script for Package-Product Relationships
 * 
 * This script validates:
 * 1. A package can contain multiple products
 * 2. A product can belong to multiple packages
 * 3. Deleting a package removes pivot records (cascade delete)
 * 4. Deleting a product removes pivot records (cascade delete)
 * 
 * Run with: php artisan tinker < database/validate_package_product_relationships.php
 * Or: php -r "require 'vendor/autoload.php'; \$app = require_once 'bootstrap/app.php'; \$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap(); require 'database/validate_package_product_relationships.php';"
 */

use App\Models\Package;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "=== Package-Product Relationship Validation ===\n\n";

// Check if pivot table exists
if (!Schema::hasTable('package_product')) {
    echo "❌ ERROR: package_product table does not exist!\n";
    echo "   Please run: php artisan migrate\n";
    exit(1);
}

echo "✓ Pivot table 'package_product' exists\n\n";

// Check foreign key constraints
$foreignKeys = DB::select("
    SELECT 
        CONSTRAINT_NAME,
        TABLE_NAME,
        COLUMN_NAME,
        REFERENCED_TABLE_NAME,
        REFERENCED_COLUMN_NAME,
        DELETE_RULE
    FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
    WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'package_product'
    AND REFERENCED_TABLE_NAME IS NOT NULL
");

echo "=== Foreign Key Constraints ===\n";
$hasCascadeDelete = false;
foreach ($foreignKeys as $fk) {
    $deleteRule = DB::selectOne("
        SELECT DELETE_RULE 
        FROM INFORMATION_SCHEMA.REFERENTIAL_CONSTRAINTS 
        WHERE CONSTRAINT_NAME = ? 
        AND CONSTRAINT_SCHEMA = DATABASE()
    ", [$fk->CONSTRAINT_NAME]);
    
    $rule = $deleteRule->DELETE_RULE ?? 'UNKNOWN';
    echo "  {$fk->COLUMN_NAME} → {$fk->REFERENCED_TABLE_NAME}.{$fk->REFERENCED_COLUMN_NAME} (DELETE: {$rule})\n";
    
    if ($rule === 'CASCADE') {
        $hasCascadeDelete = true;
    }
}

if (!$hasCascadeDelete) {
    echo "❌ WARNING: No CASCADE delete found on foreign keys!\n";
} else {
    echo "✓ Cascade delete is configured\n";
}

echo "\n=== Relationship Validation ===\n";

// Test 1: Check if Package model has products relationship
if (method_exists(Package::class, 'products')) {
    echo "✓ Package model has products() relationship\n";
} else {
    echo "❌ ERROR: Package model missing products() relationship\n";
}

// Test 2: Check if Product model has packages relationship
if (method_exists(Product::class, 'packages')) {
    echo "✓ Product model has packages() relationship\n";
} else {
    echo "❌ ERROR: Product model missing packages() relationship\n";
}

// Test 3: Validate many-to-many structure
try {
    $package = new Package();
    $productsRelation = $package->products();
    
    if ($productsRelation instanceof \Illuminate\Database\Eloquent\Relations\BelongsToMany) {
        echo "✓ Package->products() is a BelongsToMany relationship\n";
    } else {
        echo "❌ ERROR: Package->products() is not a BelongsToMany relationship\n";
    }
    
    $product = new Product();
    $packagesRelation = $product->packages();
    
    if ($packagesRelation instanceof \Illuminate\Database\Eloquent\Relations\BelongsToMany) {
        echo "✓ Product->packages() is a BelongsToMany relationship\n";
    } else {
        echo "❌ ERROR: Product->packages() is not a BelongsToMany relationship\n";
    }
} catch (\Exception $e) {
    echo "❌ ERROR: Relationship validation failed: " . $e->getMessage() . "\n";
}

// Test 4: Check unique constraint
$uniqueConstraints = DB::select("
    SELECT 
        CONSTRAINT_NAME,
        COLUMN_NAME
    FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
    WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'package_product'
    AND CONSTRAINT_NAME IN (
        SELECT CONSTRAINT_NAME 
        FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS 
        WHERE TABLE_SCHEMA = DATABASE()
        AND TABLE_NAME = 'package_product'
        AND CONSTRAINT_TYPE = 'UNIQUE'
    )
    ORDER BY ORDINAL_POSITION
");

$uniqueColumns = array_map(fn($uc) => $uc->COLUMN_NAME, $uniqueConstraints);
if (in_array('package_id', $uniqueColumns) && in_array('product_id', $uniqueColumns)) {
    echo "✓ Unique constraint on (package_id, product_id) exists\n";
} else {
    echo "❌ WARNING: Unique constraint on (package_id, product_id) may be missing\n";
}

echo "\n=== Summary ===\n";
echo "Database structure validation complete.\n";
echo "To test cascade delete behavior, you can:\n";
echo "1. Create test packages and products\n";
echo "2. Attach products to packages\n";
echo "3. Delete a package and verify pivot records are removed\n";
echo "4. Delete a product and verify pivot records are removed\n";
echo "\n";

