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
        Schema::create('order_details', function (Blueprint $table) {
            $table->bigIncrements('order_detail_no');
            $table->unsignedBigInteger('order_no')->default(1);
            $table->unsignedBigInteger('product_no')->default(1);
            $table->decimal('product_price', 15, 2)->default(0);
            $table->unsignedBigInteger('product_quantity')->default(1);
            $table->decimal('product_total_price', 15, 2)->default(0);
            $table->timestamps();
            $table->unsignedInteger('is_del')->default(0);

            /**
             * Table relationship.
             * 
             * Foreign key is used to link two tables together.
             */
            $table->foreign('order_no')->references('order_no')->on('orders')->onDelete('cascade');
            $table->foreign('product_no')->references('product_no')->on('products')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_details');
    }
};
