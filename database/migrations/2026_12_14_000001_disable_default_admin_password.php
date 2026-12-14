<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * [Indeks KAMI 5.15 / 6.15] Database yang sudah pernah menjalankan migration
 * lama masih memiliki akun admin dengan password "password". Migration ini
 * mengganti password tersebut dengan nilai acak yang tidak diketahui siapa pun,
 * sehingga kredensial bawaan tidak bisa dipakai lagi. Setelah migrate,
 * jalankan `php artisan db:seed --class=AdminUserSeeder` untuk memasang
 * kredensial admin dari environment.
 */
return new class extends Migration
{
    public function up(): void
    {
        $users = DB::table('users')
            ->whereIn('role', ['admin', 'technician'])
            ->get(['id', 'password']);

        foreach ($users as $user) {
            if (Hash::check('password', $user->password)) {
                DB::table('users')->where('id', $user->id)->update([
                    'password' => Hash::make(Str::random(64)),
                    'remember_token' => null,
                ]);
            }
        }
    }

    public function down(): void
    {
        // Tidak dikembalikan: kredensial bawaan tidak boleh dipulihkan.
    }
};
