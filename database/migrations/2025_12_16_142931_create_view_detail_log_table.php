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
        Schema::create('view_detail_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id'); // Reference to products table            
            $table->timestamps(); // created_at will indicate view time
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('view_detail_logs');
    }
};
