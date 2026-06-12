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
        Schema::create('murids', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade')->onUpdate('cascade');
            $table->string('nis', 30)->unique();
            $table->string('kelas', 50);
            $table->string('jurusan', 100);
            $table->foreignId('guru_id')->nullable()->constrained('gurus')->onDelete('set null')->onUpdate('cascade');
            $table->foreignId('tempat_pkl_id')->nullable()->constrained('tempat_pkls')->onDelete('set null')->onUpdate('cascade');
            $table->date('tgl_mulai_pkl');
            $table->date('tgl_selesai_pkl');
            $table->enum('status_pkl', ['belum', 'aktif', 'selesai'])->default('belum');
            $table->timestamps();

            $table->index('status_pkl');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('murids');
    }
};
