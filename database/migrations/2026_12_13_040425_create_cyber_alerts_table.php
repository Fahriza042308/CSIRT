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
    Schema::create('cyber_alerts', function (Blueprint $table) {
        $table->id();
        $table->string('tag'); // Contoh: WEB SHELL • PHP2SHELL
        $table->string('severity'); // kritis, tinggi, sedang
        $table->string('judul');
        $table->text('ringkasan');
        $table->text('mitigasi');
        $table->string('gambar_url')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cyber_alerts');
    }
};
