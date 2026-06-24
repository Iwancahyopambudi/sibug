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
        Schema::create('project_invitations', function (Blueprint $table) {
            $table->id();

            // Project yang mengundang
            $table->foreignId('project_id')
                ->constrained()
                ->cascadeOnDelete();

            // PM yang mengirim undangan
            $table->foreignId('invited_by')
                ->constrained('users')
                ->cascadeOnDelete();

            // User yang diundang (boleh null jika belum memiliki akun)
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Nama & email penerima
            $table->string('name');
            $table->string('email');

            // Role yang diberikan di project
            $table->enum('role', [
                'dev',
                'tester'
            ]);

            // Token unik untuk link invitation
            $table->string('token')->unique();

            // Status invitation
            $table->enum('status', [
                'pending',
                'accepted',
                'rejected',
                'expired'
            ])->default('pending');

            // Waktu diterima
            $table->timestamp('accepted_at')->nullable();

            // Masa berlaku invitation
            $table->timestamp('expires_at')->nullable();

            $table->timestamps();

            // Satu email hanya boleh diundang sekali dalam satu project
            $table->unique(['project_id', 'email']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_invitations');
    }
};