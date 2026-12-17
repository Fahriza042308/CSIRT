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
    Schema::create('incident_reports', function (Blueprint $table) {
        $table->id();
        $table->string('ticket_code')->unique(); // Contoh: INC-20261213-001
        $table->string('instansi');
        $table->string('tlp')->default('TLP:AMBER'); // TLP:RED, TLP:AMBER, TLP:GREEN
        $table->string('kritikalitas')->default('P2'); // P1, P2, P3
        $table->string('jenis_insiden');
        $table->text('kronologi');
        $table->string('status')->default('Menunggu Triase'); // Menunggu Triase, Ditangani, Selesai
        $table->text('catatan_soc')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incident_reports');
    }
};
