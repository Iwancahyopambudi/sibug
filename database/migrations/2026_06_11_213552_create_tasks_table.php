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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();

            // Project terkait
            $table->foreignId('project_id')
                ->constrained()
                ->cascadeOnDelete();

            // Developer yang mengerjakan
            $table->foreignId('assigned_to')
                ->constrained('users')
                ->cascadeOnDelete();

            // PM yang membuat task
            $table->foreignId('created_by')
                ->constrained('users')
                ->cascadeOnDelete();

            // Kode task
            $table->string('task_code')->unique();

            // Nama task
            $table->string('title');

            // Deskripsi
            $table->text('description')->nullable();

            // Prioritas
            $table->enum('priority', [
                'low',
                'medium',
                'high',
                'critical'
            ])->default('medium');

            // Status
            $table->enum('status', [
                'todo',
                'in_progress',
                'review',
                'done'
            ])->default('todo');

            // Progress (%)
            $table->unsignedTinyInteger('progress')->default(0);

            // Deadline task
            $table->date('due_date')->nullable();

            // Mulai dikerjakan
            $table->timestamp('started_at')->nullable();

            // Selesai dikerjakan
            $table->timestamp('completed_at')->nullable();

            // Catatan developer
            $table->text('note')->nullable();

            $table->timestamps();

            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};