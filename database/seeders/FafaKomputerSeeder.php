<?php

namespace Database\Seeders;

use App\Models\CatalogItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class FafaKomputerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus slug lama yang digantikan agar tidak duplikat
        CatalogItem::whereIn('slug', [
            'deep-clean-repasta-master',
            'penggantian-baterai-original',
            'upgrade-nvme-ssd-ram-ddr5',
            'servis-motherboard-gpu',
        ])->delete();

        $items = [
            [
                'category' => 'service',
                'name' => 'Repasta Laptop',
                'slug' => 'repasta-laptop',
                'badge_label' => 'Performa Ekstrem',
                'highlight_metric' => '-18°C',
                'description' => 'Layanan repasting presisi menggunakan Thermal Grizzly Kryonaut & Honeywell PTM7950 phase-change pad standar kompetisi industri tanpa risiko korosi komponen. Mengembalikan stabilitas boost clock dan menurunkan suhu prosesor/GPU.',
                'price_min' => 50000,
                'price_max' => 75000,
                'subcategories' => [
                    ['name' => 'Pasta dari kami (fafakomputer)', 'price' => 75000, 'is_custom_price' => false],
                    ['name' => 'Pasta dari pelanggan (bawa sendiri)', 'price' => 50000, 'is_custom_price' => false],
                    ['name' => 'Request pasta tertentu', 'price' => null, 'is_custom_price' => true],
                ],
                'warranty_days' => 7,
                'stamp_reward' => 1,
                'is_active' => true,
            ],
            [
                'category' => 'service',
                'name' => 'Jasa Penggantian Baterai (Baterai dari Pihak Member)',
                'slug' => 'jasa-penggantian-baterai',
                'badge_label' => 'Pemasangan Presisi',
                'highlight_metric' => 'ESD-SAFE LAB',
                'description' => 'Jasa pembongkaran dan pemasangan baterai laptop secara aman menggunakan peralatan ESD-safe standar lab (unit baterai disediakan oleh pihak member), termasuk kalibrasi sistem daya.',
                'price_min' => 75000,
                'price_max' => null,
                'subcategories' => [
                    ['name' => 'Baterai dari pelanggan (bawa sendiri)', 'price' => 75000, 'is_custom_price' => false],
                    ['name' => 'Baterai dari kami (fafakomputer)', 'price' => null, 'is_custom_price' => true],
                    ['name' => 'Request baterai tertentu', 'price' => null, 'is_custom_price' => true],
                ],
                'warranty_days' => 7,
                'stamp_reward' => 1,
                'is_active' => true,
            ],
            [
                'category' => 'service',
                'name' => 'Deep Clean',
                'slug' => 'deep-clean',
                'badge_label' => 'Thermal Cleaning',
                'highlight_metric' => 'AIRFLOW MAX',
                'description' => 'Pembersihan debu menyeluruh pada heatsink, kipas pendingin, ventilasi airflow, serta pembersihan area motherboard dan keyboard dengan cairan pembersih non-konduktif.',
                'price_min' => 75000,
                'price_max' => null,
                'warranty_days' => 7,
                'stamp_reward' => 1,
                'is_active' => true,
            ],
        ];

        foreach ($items as $item) {
            CatalogItem::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }

        // Akun Administrator & Teknisi Contoh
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

        // Hapus akun dummy contoh jika masih ada
        User::where('email', 'member@fafakomputer.com')->delete();
    }
}

