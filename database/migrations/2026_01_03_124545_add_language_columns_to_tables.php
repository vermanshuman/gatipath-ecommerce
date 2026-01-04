<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Add language columns to categories
        if (Schema::hasTable('categories') && !Schema::hasColumn('categories', 'name_bn')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->string('name_bn')->nullable()->after('name');
            });
        }

        // Add language columns to subcategories
        if (Schema::hasTable('subcategories') && !Schema::hasColumn('subcategories', 'subcategoryName_bn')) {
            Schema::table('subcategories', function (Blueprint $table) {
                $table->string('subcategoryName_bn')->nullable()->after('subcategoryName');
            });
        }

        // Add language columns to childcategories
        if (Schema::hasTable('childcategories') && !Schema::hasColumn('childcategories', 'childcategoryName_bn')) {
            Schema::table('childcategories', function (Blueprint $table) {
                $table->string('childcategoryName_bn')->nullable()->after('childcategoryName');
            });
        }

        // Add language columns to products
        if (Schema::hasTable('products') && !Schema::hasColumn('products', 'name_bn')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('name_bn')->nullable()->after('name');
                $table->text('description_bn')->nullable()->after('description');
                $table->text('short_description_bn')->nullable()->after('short_description');
            });
        }

        // Add language columns to menus
        if (Schema::hasTable('menus') && !Schema::hasColumn('menus', 'name_bn')) {
            Schema::table('menus', function (Blueprint $table) {
                $table->string('name_bn')->nullable()->after('name');
            });
        }

        // Add language columns to create_pages
        if (Schema::hasTable('create_pages') && !Schema::hasColumn('create_pages', 'name_bn')) {
            Schema::table('create_pages', function (Blueprint $table) {
                $table->string('name_bn')->nullable()->after('name');
                $table->text('description_bn')->nullable()->after('description');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('name_bn');
        });

        Schema::table('subcategories', function (Blueprint $table) {
            $table->dropColumn('subcategoryName_bn');
        });

        Schema::table('childcategories', function (Blueprint $table) {
            $table->dropColumn('childcategoryName_bn');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['name_bn', 'description_bn', 'short_description_bn']);
        });

        if (Schema::hasTable('menus')) {
            Schema::table('menus', function (Blueprint $table) {
                $table->dropColumn('name_bn');
            });
        }

        if (Schema::hasTable('create_pages')) {
            Schema::table('create_pages', function (Blueprint $table) {
                $table->dropColumn(['name_bn', 'description_bn']);
            });
        }
    }
};
