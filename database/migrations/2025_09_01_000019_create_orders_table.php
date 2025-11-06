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
        Schema::create('orders', function (Blueprint $table) {
            $table->bigIncrements('order_no');
            $table->string('orderer_full_name', 64);
            $table->string('orderer_email', 64);
            $table->string('orderer_phone', 20);
            $table->unsignedInteger('order_type')->default(0);
            $table->decimal('subtotal_price', 15, 2)->default(0);
            $table->decimal('tax_price', 15, 2)->default(0);
            $table->decimal('tip_price', 15, 2)->default(0);
            $table->decimal('grand_total_price', 15, 2)->default(0);
            $table->unsignedInteger('order_status')->default(0);
            $table->unsignedInteger('payment_status')->default(0);
            $table->datetime('fulfillment_date')->nullable();
            $table->timestamps();
            $table->unsignedInteger('is_del')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
