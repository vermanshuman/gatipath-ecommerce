<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Package;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ValidatePackageProductRelationships extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'validate:package-product-relationships';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Validate Package-Product many-to-many relationships and cascade delete behavior';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('=== Package-Product Relationship Validation ===');
        $this->newLine();

        $allPassed = true;

        // 1. Check if pivot table exists
        $allPassed = $this->validatePivotTable() && $allPassed;

        // 2. Check foreign key constraints with cascade delete
        $allPassed = $this->validateForeignKeys() && $allPassed;

        // 3. Check unique constraint
        $allPassed = $this->validateUniqueConstraint() && $allPassed;

        // 4. Validate Eloquent relationships
        $allPassed = $this->validateEloquentRelationships() && $allPassed;

        // 5. Test many-to-many functionality (if data exists)
        $allPassed = $this->validateManyToManyFunctionality() && $allPassed;

        $this->newLine();
        if ($allPassed) {
            $this->info('✓ All validations passed!');
            return Command::SUCCESS;
        } else {
            $this->error('✗ Some validations failed. Please check the output above.');
            return Command::FAILURE;
        }
    }

    /**
     * Validate pivot table exists
     */
    private function validatePivotTable(): bool
    {
        $this->info('1. Checking pivot table...');
        
        if (!Schema::hasTable('package_product')) {
            $this->error('   ✗ package_product table does not exist!');
            $this->warn('   Run: php artisan migrate');
            return false;
        }

        $columns = Schema::getColumnListing('package_product');
        $requiredColumns = ['id', 'package_id', 'product_id', 'sort_order', 'created_at', 'updated_at'];
        
        foreach ($requiredColumns as $column) {
            if (!in_array($column, $columns)) {
                $this->error("   ✗ Missing column: {$column}");
                return false;
            }
        }

        $this->info('   ✓ Pivot table exists with all required columns');
        return true;
    }

    /**
     * Validate foreign key constraints with cascade delete
     */
    private function validateForeignKeys(): bool
    {
        $this->info('2. Checking foreign key constraints...');

        try {
            $constraints = DB::select("
                SELECT 
                    kcu.CONSTRAINT_NAME,
                    kcu.COLUMN_NAME,
                    kcu.REFERENCED_TABLE_NAME,
                    kcu.REFERENCED_COLUMN_NAME,
                    rc.DELETE_RULE
                FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE kcu
                JOIN INFORMATION_SCHEMA.REFERENTIAL_CONSTRAINTS rc 
                    ON kcu.CONSTRAINT_NAME = rc.CONSTRAINT_NAME
                    AND kcu.CONSTRAINT_SCHEMA = rc.CONSTRAINT_SCHEMA
                WHERE kcu.TABLE_SCHEMA = DATABASE()
                AND kcu.TABLE_NAME = 'package_product'
                AND kcu.REFERENCED_TABLE_NAME IS NOT NULL
            ");

            if (count($constraints) < 2) {
                $this->error('   ✗ Missing foreign key constraints');
                return false;
            }

            $hasPackageCascade = false;
            $hasProductCascade = false;

            foreach ($constraints as $constraint) {
                if ($constraint->COLUMN_NAME === 'package_id' && $constraint->DELETE_RULE === 'CASCADE') {
                    $hasPackageCascade = true;
                    $this->info("   ✓ package_id → packages.id (CASCADE DELETE)");
                } elseif ($constraint->COLUMN_NAME === 'product_id' && $constraint->DELETE_RULE === 'CASCADE') {
                    $hasProductCascade = true;
                    $this->info("   ✓ product_id → products.id (CASCADE DELETE)");
                }
            }

            if (!$hasPackageCascade) {
                $this->error('   ✗ package_id foreign key missing CASCADE delete');
                return false;
            }

            if (!$hasProductCascade) {
                $this->error('   ✗ product_id foreign key missing CASCADE delete');
                return false;
            }

            return true;
        } catch (\Exception $e) {
            $this->error("   ✗ Error checking foreign keys: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Validate unique constraint on (package_id, product_id)
     */
    private function validateUniqueConstraint(): bool
    {
        $this->info('3. Checking unique constraint...');

        try {
            $uniqueConstraints = DB::select("
                SELECT 
                    kcu.CONSTRAINT_NAME,
                    GROUP_CONCAT(kcu.COLUMN_NAME ORDER BY kcu.ORDINAL_POSITION) as columns
                FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE kcu
                JOIN INFORMATION_SCHEMA.TABLE_CONSTRAINTS tc
                    ON kcu.CONSTRAINT_NAME = tc.CONSTRAINT_NAME
                    AND kcu.CONSTRAINT_SCHEMA = tc.CONSTRAINT_SCHEMA
                WHERE kcu.TABLE_SCHEMA = DATABASE()
                AND kcu.TABLE_NAME = 'package_product'
                AND tc.CONSTRAINT_TYPE = 'UNIQUE'
                GROUP BY kcu.CONSTRAINT_NAME
            ");

            $hasUnique = false;
            foreach ($uniqueConstraints as $constraint) {
                $columns = explode(',', $constraint->columns);
                sort($columns);
                if ($columns === ['package_id', 'product_id']) {
                    $hasUnique = true;
                    $this->info('   ✓ Unique constraint on (package_id, product_id) exists');
                    break;
                }
            }

            if (!$hasUnique) {
                $this->error('   ✗ Unique constraint on (package_id, product_id) is missing');
                return false;
            }

            return true;
        } catch (\Exception $e) {
            $this->error("   ✗ Error checking unique constraint: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Validate Eloquent relationships
     */
    private function validateEloquentRelationships(): bool
    {
        $this->info('4. Checking Eloquent relationships...');

        $passed = true;

        // Check Package model
        if (!method_exists(Package::class, 'products')) {
            $this->error('   ✗ Package model missing products() relationship');
            $passed = false;
        } else {
            $relation = (new Package())->products();
            if ($relation instanceof \Illuminate\Database\Eloquent\Relations\BelongsToMany) {
                $this->info('   ✓ Package->products() is BelongsToMany');
            } else {
                $this->error('   ✗ Package->products() is not BelongsToMany');
                $passed = false;
            }
        }

        // Check Product model
        if (!method_exists(Product::class, 'packages')) {
            $this->error('   ✗ Product model missing packages() relationship');
            $passed = false;
        } else {
            $relation = (new Product())->packages();
            if ($relation instanceof \Illuminate\Database\Eloquent\Relations\BelongsToMany) {
                $this->info('   ✓ Product->packages() is BelongsToMany');
            } else {
                $this->error('   ✗ Product->packages() is not BelongsToMany');
                $passed = false;
            }
        }

        return $passed;
    }

    /**
     * Validate many-to-many functionality with actual data
     */
    private function validateManyToManyFunctionality(): bool
    {
        $this->info('5. Testing many-to-many functionality...');

        try {
            // Check if we have any packages and products
            $packageCount = Package::count();
            $productCount = Product::count();
            $pivotCount = DB::table('package_product')->count();

            $this->info("   Found: {$packageCount} packages, {$productCount} products, {$pivotCount} relationships");

            if ($packageCount === 0 || $productCount === 0) {
                $this->warn('   ⚠ No data to test. Create packages and products to test relationships.');
                return true; // Not a failure, just no data
            }

            // Test: A package can contain multiple products
            $packageWithMultipleProducts = Package::has('products', '>', 1)->first();
            if ($packageWithMultipleProducts) {
                $this->info("   ✓ Package '{$packageWithMultipleProducts->name}' contains multiple products");
            } else {
                $this->warn('   ⚠ No package found with multiple products');
            }

            // Test: A product can belong to multiple packages
            $productInMultiplePackages = Product::has('packages', '>', 1)->first();
            if ($productInMultiplePackages) {
                $this->info("   ✓ Product '{$productInMultiplePackages->name}' belongs to multiple packages");
            } else {
                $this->warn('   ⚠ No product found in multiple packages');
            }

            return true;
        } catch (\Exception $e) {
            $this->error("   ✗ Error testing functionality: " . $e->getMessage());
            return false;
        }
    }
}
