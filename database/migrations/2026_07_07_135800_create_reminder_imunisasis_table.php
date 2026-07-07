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
        Schema::create('reminder_imunisasis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_anak');
            $table->string('jenis_vaksin');
            $table->date('tanggal_jadwal');
            $table->string('status_imunisasi');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reminder_imunisasis');
    }
};
