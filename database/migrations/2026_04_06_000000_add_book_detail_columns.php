<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            if (!Schema::hasColumn('books', 'kategori')) {
                $table->string('kategori')->nullable()->after('tahun_terbit');
            }
            if (!Schema::hasColumn('books', 'jenis')) {
                $table->string('jenis')->nullable()->after('kategori');
            }
            if (!Schema::hasColumn('books', 'deskripsi')) {
                $table->text('deskripsi')->nullable()->after('jenis');
            }
            if (!Schema::hasColumn('books', 'gambar')) {
                $table->string('gambar')->nullable()->after('deskripsi');
            }
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            if (Schema::hasColumn('books', 'gambar')) {
                $table->dropColumn('gambar');
            }
            if (Schema::hasColumn('books', 'deskripsi')) {
                $table->dropColumn('deskripsi');
            }
            if (Schema::hasColumn('books', 'jenis')) {
                $table->dropColumn('jenis');
            }
            if (Schema::hasColumn('books', 'kategori')) {
                $table->dropColumn('kategori');
            }
        });
    }
};
