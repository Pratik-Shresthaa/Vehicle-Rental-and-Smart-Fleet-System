<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deposits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->unique()->constrained()->cascadeOnDelete();
            $table->decimal('amount_held', 10, 2);
            $table->decimal('deductions_total', 10, 2)->default(0);
            $table->decimal('refunded_amount', 10, 2)->default(0);
            $table->enum('status', ['held', 'settled', 'refunded'])->default('held');
            $table->dateTime('settled_at')->nullable();
            $table->text('settlement_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deposits');
    }
};
