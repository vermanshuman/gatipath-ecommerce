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
       Schema::create('packages', function (Blueprint $table) {
    $table->bigIncrements('id');

    $table->string('name');           // Package title
    $table->string('slug')->unique(); // SEO URL
    $table->text('description')->nullable();
    $table->text('highlights')->nullable(); // JSON or text for highlights
    $table->text('itinerary')->nullable(); // JSON or text for itinerary
    $table->text('inclusions')->nullable(); // JSON or text for inclusions
    $table->text('exclusions')->nullable(); // JSON or text for exclusions
    $table->text('cancellation_policy')->nullable(); // Cancellation policy

    $table->integer('old_price')->nullable(); // Sum of book prices
    $table->integer('package_price');         // Discounted price

    $table->string('duration')->nullable(); // e.g., "7 Days / 6 Nights"
    $table->string('group_size')->nullable(); // e.g., "Max 15 People"
    $table->string('languages')->nullable(); // e.g., "English, Spanish"
    $table->string('location')->nullable(); // e.g., "Multiple Cities"
    $table->string('image')->nullable(); // Main image path

    $table->tinyInteger('status')->default(1); // 1=active, 0=inactive

    $table->timestamps();
});


    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('packages');
    }
};
