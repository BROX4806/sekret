<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('items', function (Blueprint $t) {
            $t->id();
            $t->string('kode')->unique();
            $t->string('nama');
            $t->string('kategori');
            $t->unsignedInteger('stok')->default(0);
            $t->string('kondisi')->default('baik'); // baik | rusak ringan | rusak berat
            $t->string('lokasi')->nullable();
            $t->timestamps();
        });

        Schema::create('inventory_transactions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('item_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete(); // pencatat
            $t->string('tipe'); // masuk | keluar | kembali | hilang
            $t->unsignedInteger('jumlah');
            $t->string('peminjam')->nullable();
            $t->string('keterangan')->nullable();
            $t->date('tanggal');
            $t->timestamps();
        });

        Schema::create('rooms', function (Blueprint $t) {
            $t->id();
            $t->string('nama');
            $t->unsignedInteger('kapasitas');
            $t->string('lokasi')->nullable();
            $t->timestamps();
        });

        Schema::create('booking_letters', function (Blueprint $t) {
            $t->id();
            $t->string('nomor_surat')->nullable();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete(); // pemohon
            $t->foreignId('room_id')->constrained()->cascadeOnDelete();
            $t->string('kegiatan');
            $t->date('tanggal');
            $t->time('jam_mulai');
            $t->time('jam_selesai');
            $t->unsignedInteger('jumlah_peserta');
            $t->string('keterangan')->nullable();
            $t->string('status')->default('diajukan'); // diajukan | disetujui | ditolak
            $t->string('catatan')->nullable();          // alasan dari pengurus
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_letters');
        Schema::dropIfExists('rooms');
        Schema::dropIfExists('inventory_transactions');
        Schema::dropIfExists('items');
    }
};
