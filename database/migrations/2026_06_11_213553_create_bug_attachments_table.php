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
        Schema::create('bug_attachments', function (Blueprint $table) {
            $table->id();

            // Relasi ke bug
            $table->foreignId('bug_id')
                ->constrained()
                ->cascadeOnDelete();

            // Nama file asli
            $table->string('file_name');

            // Nama file yang disimpan di storage
            $table->string('file_path');

            // MIME Type
            $table->string('mime_type')->nullable();

            // Tipe file
            $table->enum('file_type', [
                'image',
                'video',
                'document',
                'other'
            ])->default('image');

            // Ukuran file (bytes)
            $table->unsignedBigInteger('file_size')->nullable();

            // User yang mengupload
            $table->foreignId('uploaded_by')
                ->constrained('users')
                ->cascadeOnDelete();

            // Keterangan tambahan
            $table->string('caption')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bug_attachments');
    }
};