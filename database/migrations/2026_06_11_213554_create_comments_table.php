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
        Schema::create('comments', function (Blueprint $table) {
            $table->id();

            // Relasi ke bug
            $table->foreignId('bug_id')
                ->constrained()
                ->cascadeOnDelete();

            // User yang membuat komentar
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Isi komentar
            $table->text('comment');

            // Parent comment (untuk reply/thread)
            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('comments')
                ->nullOnDelete();

            // Apakah komentar sudah diedit
            $table->boolean('is_edited')->default(false);

            // Waktu edit
            $table->timestamp('edited_at')->nullable();

            // Soft delete
            $table->softDeletes();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};