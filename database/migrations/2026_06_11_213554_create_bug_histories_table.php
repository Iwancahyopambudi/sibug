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
        Schema::create('bug_histories', function (Blueprint $table) {
            $table->id();

            // Relasi ke bug
            $table->foreignId('bug_id')
                ->constrained()
                ->cascadeOnDelete();

            // User yang melakukan aksi
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Status sebelum perubahan
            $table->string('old_status')->nullable();

            // Status setelah perubahan
            $table->string('new_status');

            // Aktivitas yang dilakukan
            $table->enum('action', [
                'created',
                'updated',
                'assigned',
                'in_progress',
                'solved',
                'closed',
                'reopened',
                'commented'
            ]);

            // Catatan tambahan
            $table->text('note')->nullable();

            // IP Address (opsional)
            $table->string('ip_address')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bug_histories');
    }
};