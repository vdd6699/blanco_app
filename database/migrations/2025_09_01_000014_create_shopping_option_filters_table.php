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
        Schema::create('shopping_option_filters', function (Blueprint $table) {
            $table->bigIncrements('filter_no');
            $table->unsignedBigInteger('detail_no')->default(1);
            $table->unsignedInteger('position')->default(0);
            $table->unsignedBigInteger('created_by')->default(1);
            $table->unsignedBigInteger('updated_by')->default(1);
            $table->timestamps();
            $table->unsignedInteger('is_del')->default(0);

            /**
             * Table relationship.
             * 
             * Foreign key is used to link two tables together.
             */
            $table->foreign('detail_no')->references('detail_no')->on('shopping_option_details')->onDelete('cascade');
            $table->foreign('created_by')->references('user_no')->on('users')->onDelete('cascade');
            $table->foreign('updated_by')->references('user_no')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shopping_option_filters');
    }
};
