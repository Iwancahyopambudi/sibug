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
        Schema::create('files', function (Blueprint $table) {
            $table->id();

            // Project yang memiliki file
            $table->foreignId('project_id')
                ->constrained()
                ->cascadeOnDelete();

            // User yang mengupload
            $table->foreignId('uploaded_by')
                ->constrained('users')
                ->cascadeOnDelete();

            // Nama file asli
            $table->string('file_name');

            // Nama/path file di storage
            $table->string('file_path');

            // MIME type
            $table->string('mime_type')->nullable();

            // Tipe file
            $table->enum('file_type', [
                'image',
                'document',
                'spreadsheet',
                'presentation',
                'archive',
                'video',
                'other'
            ])->default('document');

            // Ukuran file (byte)
            $table->unsignedBigInteger('file_size')->nullable();

            // Deskripsi file
            $table->text('description')->nullable();

            // Versi dokumen (opsional)
            $table->string('version')->default('1.0');

            // Status aktif
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('files');
    }
};