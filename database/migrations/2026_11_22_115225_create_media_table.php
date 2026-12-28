<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Membuat tabel media untuk menyimpan data anime dan manga (FlipPlay).
     */
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            // Primary key auto-increment
            $table->id();

            // Judul media: wajib diisi dan unik agar tidak ada judul kembar
            $table->string('title')->unique();

            // Tipe media: 'anime' atau 'manga'
            $table->enum('type', ['anime', 'manga']);

            // Genre media (misal: 'Action/Adventure', 'Drama', dll.)
            $table->string('genre');

            // Rating media skala 0.0 - 10.0
            $table->decimal('rating', 3, 1)->default(0.0);

            // Total episode (opsional, khusus untuk media bertipe anime)
            $table->integer('episodes')->nullable();

            // Total chapter (opsional, khusus untuk media bertipe manga)
            $table->integer('chapters')->nullable();

            // created_at dan updated_at
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
