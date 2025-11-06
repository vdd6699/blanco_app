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
        Schema::create('delivery_orders', function (Blueprint $table) {
            $table->bigIncrements('delivery_order_no');
            $table->unsignedBigInteger('order_no')->default(1);
            $table->text('address');
            $table->text('building')->nullable();
            $table->text('company')->nullable();
            $table->text('city')->nullable();
            $table->text('postal_code')->nullable();
            $table->datetime('delivery_time')->nullable();
            $table->time('special_time')->nullable();
            $table->timestamps();
            $table->unsignedInteger('is_del')->default(0);

            /**
             * Table relationship.
             * 
             * Foreign key is used to link two tables together.
             */
            $table->foreign('order_no')->references('order_no')->on('orders')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('delivery_orders');
    }
};
