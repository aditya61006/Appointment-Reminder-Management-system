<?php

use App\Models\Appointment;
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
        Schema::create('reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained()->cascadeOnDelete();
            $table->enum('reminder_type', ['15_minutes','30_minutes','1_hour','1_day']);
            $table->dateTime('reminder_at');
            $table->text('message')->nullable();
            $table->enum('status', ['pending','sent','failed'])->default('pending');
            $table->dateTime('sent_at')->nullable();
            $table->timestamps();
            $table->unique(['appointment_id', 'reminder_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reminders');
    }
};
