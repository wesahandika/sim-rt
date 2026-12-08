<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_tiket', 40)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('barang_id')->nullable()->constrained('barangs')->nullOnDelete();
            $table->string('jenis_pengajuan', 50)->index(); // Permintaan Barang Baru | Aduan Barang Rusak
            $table->string('nama_barang', 150);
            $table->unsignedInteger('jumlah')->default(1);
            $table->unsignedInteger('jumlah_disetujui')->nullable();
            $table->string('satuan', 30)->default('Unit');
            $table->string('lokasi_ruangan', 150)->index();
            $table->date('tanggal_pengajuan')->index();
            $table->text('keterangan');
            $table->string('foto_bukti', 255)->nullable();
            $table->string('status', 30)->default('Menunggu')->index(); // Menunggu | Disetujui | Ditolak | Selesai
            $table->text('catatan_admin')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->boolean('is_read_by_user')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuans');
    }
};
