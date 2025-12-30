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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->json('name');
            $table->json('description')->nullable();
            $table->json('short_description')->nullable();
            $table->boolean('visible')->default(true);
            $table->decimal('price', 8, 2);
            $table->json('payment_methods')->nullable();
            $table->enum('schedule_type', [\App\Models\Service::SPECIFIC_PERIOd,\App\Models\Service::OPEN])->nullable()->default(\App\Models\Service::OPEN); // Type of schedule
            $table->enum('time_type', [\App\Models\Service::HOUR,\App\Models\Service::DAYS])->nullable()->default(\App\Models\Service::DAYS); // Type of schedule
            $table->boolean('has_time_options')->default(false); // If the service has time options
            $table->integer('period_time')->nullable();
            $table->integer('total_number_of_times_of_booking')->nullable();
            $table->bigInteger('order');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
