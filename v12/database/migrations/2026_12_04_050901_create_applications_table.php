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
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('course_type');    // Курсы повышения квалификации / переподготовки / по охране труда
            $table->date('start_date');       // Удобная дата начала обучения
            $table->string('payment_method'); // Способ оплаты (наличными / картой / переводом)
            $table->string('status')->default('Новая'); // Новая, Идет обучение, Обучение завершено
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
