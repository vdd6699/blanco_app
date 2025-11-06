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
        Schema::create('products', function (Blueprint $table) {
            $table->bigIncrements('product_no');
            $table->string('product_id', 32);
            $table->text('product_name');
            $table->text('product_description')->nullable();
            $table->text('product_image_url');
            $table->unsignedBigInteger('quantity')->default(0);
            $table->unsignedBigInteger('sold_quantity')->default(0);
            $table->decimal('standard_price', 15, 2)->default(0);
            $table->decimal('deluxe_price', 15, 2)->default(0);
            $table->decimal('luxury_price', 15, 2)->default(0);
            $table->unsignedBigInteger('category_no')->default(0);
            $table->unsignedBigInteger('created_by')->default(1);
            $table->unsignedBigInteger('updated_by')->default(1);
            $table->timestamps();
            $table->unsignedInteger('is_del')->default(0);

            /**
             * Table relationship.
             * 
             * Foreign key is used to link two tables together.
             */
            $table->foreign('category_no')->references('category_no')->on('categories')->onDelete('cascade');
            $table->foreign('created_by')->references('user_no')->on('users')->onDelete('cascade');
            $table->foreign('updated_by')->references('user_no')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
