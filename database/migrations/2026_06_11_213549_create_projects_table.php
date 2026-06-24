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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();

            // PM yang membuat project
            $table->foreignId('pm_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Kode project (misal: PRJ-0001)
            $table->string('project_code')->unique();

            // Nama project
            $table->string('project_name');

            // Deskripsi project
            $table->text('description')->nullable();

            // Deadline
            $table->date('deadline');

            // Status project
            $table->enum('status', [
                'planning',
                'development',
                'testing',
                'completed',
                'cancelled'
            ])->default('planning');

            // Persentase progress (0-100)
            $table->unsignedTinyInteger('progress')->default(0);

            // Tanggal mulai
            $table->date('start_date')->nullable();

            // Tanggal selesai
            $table->date('completed_date')->nullable();

            $table->timestamps();

            // Jika ingin mendukung soft delete
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};