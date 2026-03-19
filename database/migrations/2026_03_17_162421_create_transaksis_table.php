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
        Schema::create('transaksis', function (Blueprint $table) {

        $table->id('id_transaksi');

        $table->string('kode_transaksi')->unique();

        $table->date('tanggal_masuk');

        $table->date('tanggal_selesai')->nullable();

        $table->enum('status',['diterima','diproses','selesai','diambil']);

        $table->integer('total_harga')->default(0);

        $table->foreignId('id_pelanggan')->constrained('pelanggans','id_pelanggan');

        $table->foreignId('id_cabang')->constrained('cabangs','id_cabang');

        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
