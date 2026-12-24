<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('last_name', 120);
            $table->string('phone', 20);
            $table->string('email');
            $table->string('city_state');
            $table->string('pin_code', 6);
            $table->string('address', 1000);
            $table->string('landmark', 500)->nullable();
            $table->string('property_type', 40);
            $table->decimal('area', 12, 2);
            $table->decimal('frontage', 10, 2)->nullable();
            $table->string('authority', 40);
            $table->boolean('can_use_for_car_wash');
            $table->string('rent', 120)->nullable();
            $table->text('message')->nullable();
            $table->boolean('contact_consent');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_enquiries');
    }
};
