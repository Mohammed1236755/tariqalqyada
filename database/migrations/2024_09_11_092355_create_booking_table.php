<?php

use App\Models\Client;
use App\Models\Coupon;
use App\Models\Service;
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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->foreignIdFor(Client::class)->nullable()->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignIdFor(Coupon::class)->nullable()->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignIdFor(Service::class)->nullable()->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->tinyInteger('status')->default(\App\Models\Booking::UNPAIED);
            $table->tinyInteger('payment_method')->nullable();
            $table->text('payed_by')->nullable();
            $table->json('payment_details')->nullable();
            $table->double('tax')->default(0);
            $table->double('price')->nullable();
            $table->double('total_amount')->nullable();
            $table->boolean('notified')->default(false);
            $table->boolean('tax_on_merchant')->default(false);
            $table->tinyInteger('arrived_status')->default(\App\Models\Booking::PENDING);

            $table->boolean('qr_scaned')->default(false);
            $table->dateTime('start_date')->nullable(); // وقت البدء
            $table->dateTime('end_date')->nullable(); // وقت النهاية
            $table->double('coupon_value')->nullable()->default(0); // adjust column position if needed
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
