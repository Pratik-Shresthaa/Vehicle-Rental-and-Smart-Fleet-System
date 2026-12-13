<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('brand')->nullable();
            $table->enum('type', ['car', 'jeep', 'bike', 'scooter', 'other'])->default('car');
            $table->string('registration_number')->unique();
            $table->unsignedSmallInteger('year')->nullable();
            $table->unsignedTinyInteger('seats')->default(1);
            $table->string('fuel_type')->nullable();
            $table->string('transmission')->nullable();
            $table->decimal('price_per_day', 10, 2);
            $table->decimal('deposit_amount', 10, 2)->default(0);
            $table->unsignedInteger('current_mileage')->default(0);
            $table->enum('status', ['available', 'rented', 'maintenance', 'unavailable'])->default('available');
            $table->string('image_path')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
