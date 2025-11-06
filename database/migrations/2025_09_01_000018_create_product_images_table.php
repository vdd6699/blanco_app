<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_images', function (Blueprint $table) {
            $table->bigIncrements('product_image_no');
            $table->unsignedBigInteger('product_no')->default(1);
            $table->text('product_image_url');
            $table->unsignedInteger('product_image_position')->default(0);
            $table->unsignedBigInteger('created_by')->default(1);
            $table->unsignedBigInteger('updated_by')->default(1);
            $table->timestamps();
            $table->unsignedInteger('is_del')->default(0);

            /**
             * Table relationship.
             * 
             * Foreign key is used to link two tables together.
             */
            $table->foreign('product_no')->references('product_no')->on('products')->onDelete('cascade');
            $table->foreign('created_by')->references('user_no')->on('users')->onDelete('cascade');
            $table->foreign('updated_by')->references('user_no')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_images');
    }
};
