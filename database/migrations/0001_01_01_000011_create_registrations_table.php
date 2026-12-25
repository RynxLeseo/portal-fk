<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('webinar_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->string('institution');
            $table->enum('participant_type', ['mahasiswa', 'dokter', 'tenaga_kesehatan', 'umum']);
            $table->enum('status', ['terdaftar', 'dibatalkan'])->default('terdaftar');
            $table->timestamps();

            $table->unique(['webinar_id', 'email']);
            $table->index(['webinar_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
