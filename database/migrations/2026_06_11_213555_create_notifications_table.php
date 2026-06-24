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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();

            // Penerima notifikasi
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Pengirim (opsional)
            $table->foreignId('sender_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Project terkait (opsional)
            $table->foreignId('project_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // Bug terkait (opsional)
            $table->foreignId('bug_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // Judul notifikasi
            $table->string('title');

            // Isi notifikasi
            $table->text('message');

            // Jenis notifikasi
            $table->enum('type', [
                'project_invitation',
                'project_created',
                'task_assigned',
                'bug_created',
                'bug_assigned',
                'bug_updated',
                'bug_solved',
                'bug_closed',
                'bug_reopened',
                'comment',
                'system'
            ])->default('system');

            // Status baca
            $table->boolean('is_read')->default(false);

            // Waktu dibaca
            $table->timestamp('read_at')->nullable();

            // Link tujuan
            $table->string('url')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};