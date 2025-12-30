<?php

use App\Models\Country;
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
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->foreignIdFor(Country::class)->nullable()->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone_number')->nullable();
            $table->tinyInteger('gender')->nullable()->default(\App\Enums\Gender::UNKNOWN);
            $table->date('dob')->nullable();
            $table->timestamp('sms_verified_at')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('user_verified_at')->nullable();
            $table->boolean('status')->default(true);
            $table->string('client_random_id')->comment('a unique number for user randomly');
            $table->string('locale')->default('ar');
            $table->longText('api_token')->comment('token for the last loggin opearation')->nullable();
            $table->string('password')->nullable();
            $table->string('timezone')->nullable();
            $table->text('provider')->nullable();
            $table->text('provider_id')->nullable();
            $table->boolean('registered_using_phone_number')->default(false);
            $table->boolean('registered_using_email')->default(false);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
