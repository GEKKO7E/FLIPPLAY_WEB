<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * [Modul 5 - File Storage] Menambahkan kolom 'file_path' pada tabel media
     * untuk menyimpan path relatif gambar/thumbnail konten di storage.
     */
    public function up(): void
    {
        Schema::table('media', function (Blueprint $table) {
            $table->string('file_path')->nullable()->after('chapters');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('media', function (Blueprint $table) {
            $table->dropColumn('file_path');
        });
    }
};
