<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * [Indeks KAMI 6.15 / 6.31] Riwayat git berisi password bawaan yang kini
 * diketahui publik: "123456" (reset member versi lama) dan "password"
 * (admin default). Akun yang masih memakainya dinonaktifkan passwordnya;
 * pemilik akun meminta reset ke admin (password acak sekali tampil).
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')->select(['id', 'password'])->orderBy('id')->chunkById(100, function ($users) {
            foreach ($users as $user) {
                if (Hash::check('123456', $user->password) || Hash::check('password', $user->password)) {
                    DB::table('users')->where('id', $user->id)->update([
                        'password' => Hash::make(Str::random(64)),
                        'must_change_password' => true,
                        'remember_token' => null,
                    ]);
                }
            }
        });
    }

    public function down(): void
    {
        // Tidak dikembalikan.
    }
};
