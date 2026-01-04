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
    Schema::create('menus', function (Blueprint $table) {
        $table->id(); // id (BIGINT)

        $table->unsignedBigInteger('parent_id')->default(0);

        $table->string('name');
        $table->string('slug')->unique();

        $table->string('image')->nullable();
        $table->string('icon')->nullable();

        $table->string('meta_title')->nullable();
        $table->text('meta_description')->nullable();
        $table->string('meta_keyword')->nullable();

        $table->boolean('front_view')->default(0);
        $table->boolean('status')->default(1);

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
        Schema::dropIfExists('menus');
    }
};
