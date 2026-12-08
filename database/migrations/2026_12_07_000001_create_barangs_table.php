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
        Schema::create('barangs', function (Blueprint $table) {
            $table->id();
            $table->string('kode_barang', 50)->unique();
            $table->string('nama_barang', 150)->index();
            $table->string('kategori', 50)->index();
            $table->unsignedInteger('jumlah')->default(1);
            $table->string('satuan', 30)->default('Unit');
            $table->string('lokasi_ruangan', 150)->index();
            $table->string('kondisi', 30)->default('Baik')->index();
            $table->date('tanggal_catat')->index();
            $table->text('catatan')->nullable();
            $table->string('foto_barang', 255)->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barangs');
    }
};
