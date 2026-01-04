<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('package_product', function (Blueprint $table) {
            // Add sort_order column if it doesn't exist
            if (!Schema::hasColumn('package_product', 'sort_order')) {
                $table->integer('sort_order')->nullable()->after('product_id');
            }
        });

        // Note: Foreign key constraints and unique index should be verified separately
        // If they don't exist with CASCADE delete, they need to be added manually
        // or through a separate migration that drops and recreates them
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('package_product', function (Blueprint $table) {
            if (Schema::hasColumn('package_product', 'sort_order')) {
                $table->dropColumn('sort_order');
            }
        });
    }
};
