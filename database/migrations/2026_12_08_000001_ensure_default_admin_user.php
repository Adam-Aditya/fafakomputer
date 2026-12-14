<?php

use Illuminate\Database\Migrations\Migration;

/**
 * [Indeks KAMI 5.15 / 6.15] Migration ini dulu membuat akun admin dengan
 * kredensial bawaan (admin/password). Isinya sengaja dikosongkan; akun admin
 * awal kini dibuat lewat Database\Seeders\AdminUserSeeder dari environment.
 * File tetap ada agar riwayat tabel `migrations` di database yang sudah
 * berjalan tidak rusak.
 */
return new class extends Migration
{
    public function up(): void
    {
        //
    }

    public function down(): void
    {
        //
    }
};
