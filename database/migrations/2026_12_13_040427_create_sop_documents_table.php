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
    Schema::create('sop_documents', function (Blueprint $table) {
        $table->id();
        $table->string('kode_sop'); // Contoh: SOP-01
        $table->string('judul');
        $table->string('deskripsi');
        $table->string('kategori_halaman')->default('edukasi'); // edukasi | pelaporan
        $table->string('file_path'); // Path PDF di storage/sop/
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sop_documents');
    }
};
