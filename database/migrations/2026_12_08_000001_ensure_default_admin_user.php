<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@fafakomputer.com'],
            [
                'name' => 'Fafa Admin Master',
                'username' => 'admin',
                'phone_wa' => '081234567890',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'service_stamp_count' => 5,
                'free_service_voucher' => 1,
                'member_tier' => 'Workstation',
            ]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tidak menghapus akun admin saat rollback
    }
};
