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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // مفتاح أجنبي للمستخدم
            $table->foreignId('service_id')->constrained()->onDelete('cascade'); // مفتاح أجنبي للخدمة
            $table->date('reservation_date'); // تاريخ الحجز
            $table->time('start_time'); // وقت البداية
            $table->time('end_time'); // وقت النهاية
            $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('pending'); // حالة الحجز
            $table->integer('guests_count')->nullable();
            $table->string('party_type')->nullable(); // نوع الحفلة
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
