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
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->tinyInteger('type');
            $table->integer('value');
            $table->date('expire_date');
            $table->boolean('except_discount_products');
            $table->double('minimum_purchases')->nullable();
            $table->integer('total_number_of_times_of_use')->nullable();
            $table->integer('total_number_of_times_of_use_for_one_customer')->nullable();
            $table->bigInteger('counter')->default(0);
            $table->boolean('visible')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
