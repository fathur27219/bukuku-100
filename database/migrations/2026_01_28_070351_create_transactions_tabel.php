<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            // NEW: relasi ke members (anggota)
            $table->foreignId('member_id')
                  ->constrained('members')
                  ->cascadeOnDelete();

            // relasi ke buku
            $table->foreignId('book_id')
                  ->constrained('books')
                  ->cascadeOnDelete();

            // tanggal-tanggal
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali'); // due date
            $table->date('tanggal_dikembalikan')->nullable();

            // status transaksi
            $table->enum('status', ['dipinjam', 'dikembalikan'])
                  ->default('dipinjam');

            // OPTIONAL (kalau mau ada denda)
            $table->integer('denda')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};