<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id(); 
            // ID utama (primary key)

            $table->string('tugas'); 
            // Judul tugas / pesanan bunga (contoh: Bouquet Mawar)

            $table->date('deadline')->nullable(); 
            // Tanggal batas pengerjaan tugas

            $table->enum('status', ['open', 'in_progress', 'done'])
                  ->default('open');
            // Status tugas:
            // open = belum dikerjakan
            // in_progress = sedang dikerjakan
            // done = sudah selesai

            $table->string('file')->nullable(); 
            // File dari admin (contoh: gambar referensi bunga / instruksi)

            $table->string('user_file')->nullable(); 
            // File dari karyawan (hasil kerja / bukti tugas selesai)

            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');
            // Relasi ke tabel users
            // Menandakan tugas ini diberikan ke karyawan mana
            // Jika user dihapus, tugas ikut terhapus

            $table->timestamps(); 
            // created_at & updated_at (otomatis dari Laravel)
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders'); 
        // Menghapus tabel jika rollback
    }
};