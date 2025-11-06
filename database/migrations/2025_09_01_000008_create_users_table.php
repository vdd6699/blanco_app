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
        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('user_no');
            $table->string('username', 64);
            $table->string('password', 64);
            $table->string('name', 64);
            $table->text('avatar')->nullable();
            $table->unsignedBigInteger('role')->default(1);
            $table->string('phone', 20)->nullable();
            $table->string('email', 64)->nullable();
            $table->text('address')->nullable();
            $table->timestamp('birth')->nullable();
            $table->timestamps();
            $table->unsignedInteger('is_del')->default(0);

            /**
             * Table relationship.
             * 
             * Foreign key is used to link two tables together.
             */
            $table->foreign('role')->references('role_no')->on('roles')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
