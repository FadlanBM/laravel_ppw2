<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambah kolom identitas Google pada tabel users.
     *
     * Catatan integrasi: proyek ini sudah memakai kolom `level` ('admin'/'user')
     * sebagai penanda peran, sehingga kolom `role` dari modul TIDAK ditambahkan
     * agar tidak ada dua sumber kebenaran untuk peran pengguna.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('google_id')->nullable()->unique()->after('email');
            $table->string('avatar')->nullable()->after('google_id');
            // User yang mendaftar lewat Google tidak punya password lokal.
            $table->string('password')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['google_id']);
            $table->dropColumn(['google_id', 'avatar']);
            $table->string('password')->nullable(false)->change();
        });
    }
};
