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
        Schema::create('jurnals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('murid_id')->constrained('murids')->onDelete('cascade')->onUpdate('cascade');
            $table->date('tanggal_kegiatan');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->text('deskripsi_kegiatan');
            $table->text('kendala')->nullable();
            $table->enum('status_jurnal', ['menunggu', 'disetujui'])->default('menunggu');
            $table->softDeletes();
            $table->timestamps();

            $table->index(['murid_id', 'tanggal_kegiatan']);
            $table->index('status_jurnal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jurnals');
    }
};
