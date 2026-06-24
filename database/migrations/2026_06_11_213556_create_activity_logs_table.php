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
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();

            // User yang melakukan aktivitas
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Jenis aktivitas
            $table->string('action');

            // Nama modul
            $table->string('module');

            // ID data yang berkaitan
            $table->unsignedBigInteger('reference_id')->nullable();

            // Tipe data yang berkaitan
            $table->string('reference_type')->nullable();

            // Deskripsi aktivitas
            $table->text('description')->nullable();

            // Data sebelum perubahan
            $table->json('old_data')->nullable();

            // Data setelah perubahan
            $table->json('new_data')->nullable();

            // IP Address
            $table->string('ip_address', 45)->nullable();

            // Browser / Device
            $table->text('user_agent')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};