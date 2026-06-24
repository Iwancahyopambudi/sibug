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
        Schema::create('bugs', function (Blueprint $table) {
            $table->id();

            // Kode bug otomatis (BUG-0001)
            $table->string('bug_code')->unique();

            // Project terkait
            $table->foreignId('project_id')
                ->constrained()
                ->cascadeOnDelete();

            // Tester yang melaporkan
            $table->foreignId('tester_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Developer yang menangani
            $table->foreignId('assigned_dev_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Judul bug
            $table->string('title');

            // Deskripsi bug
            $table->text('description');

            // Hasil yang diharapkan
            $table->text('expected_result');

            // Hasil yang ditemukan
            $table->text('actual_result');

            // URL halaman yang mengalami bug
            $table->string('url')->nullable();

            // Tingkat prioritas
            $table->enum('priority', [
                'low',
                'medium',
                'high',
                'critical'
            ])->default('medium');

            // Status bug
            $table->enum('status', [
                'pending',
                'in_progress',
                'solved',
                'closed',
                'reopened'
            ])->default('pending');

            // Waktu mulai dikerjakan
            $table->timestamp('started_at')->nullable();

            // Waktu selesai diperbaiki
            $table->timestamp('solved_at')->nullable();

            // Waktu ditutup tester
            $table->timestamp('closed_at')->nullable();

            // Catatan developer
            $table->text('developer_note')->nullable();

            // Catatan tester saat retest
            $table->text('tester_note')->nullable();

            $table->timestamps();

            // Soft delete jika diperlukan
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bugs');
    }
};