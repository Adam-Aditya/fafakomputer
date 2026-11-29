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
        ])->delete();

        $items = [
            [
                'category' => 'service',
                'name' => 'Repasta Laptop',
                'slug' => 'repasta-laptop',
                'badge_label' => 'Performa Ekstrem',
                'highlight_metric' => '-18°C',
                'description' => 'Layanan repasting presisi menggunakan Thermal Grizzly Kryonaut & Honeywell PTM7950 phase-change pad standar kompetisi industri tanpa risiko korosi komponen. Mengembalikan stabilitas boost clock dan menurunkan suhu prosesor/GPU.',
                'price_min' => 100000,
                'price_max' => null,
                'warranty_days' => 180,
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
                'warranty_days' => 30,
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
                'warranty_days' => 30,
                'stamp_reward' => 1,
                'is_active' => true,
            ],
            [
                'category' => 'sparepart',
                'name' => 'Upgrade NVMe SSD & RAM DDR5 High Endurance',
                'slug' => 'upgrade-nvme-ssd-ram-ddr5',
                'badge_label' => 'Performa Ekstrem',
                'highlight_metric' => 'UP TO 7400 MB/S',
                'description' => 'Upgrade media penyimpanan PCIe Gen 4.0 NVMe High Endurance dan modul RAM DDR5 frekuensi tinggi. Termasuk migrasi OS lancar bebas hilang data dan garansi seumur hidup untuk modul memori.',
                'price_min' => 550000,
                'price_max' => 2400000,
                'warranty_days' => 365,
                'stamp_reward' => 1,
                'is_active' => true,
            ],
            [
                'category' => 'service',
                'name' => 'Servis Komponen Motherboard & Reballing GPU',
                'slug' => 'servis-motherboard-gpu',
                'badge_label' => 'Presisi Mikro ESD',
                'highlight_metric' => 'ESD-SAFE LAB',
                'description' => 'Penanganan unit mati total, short-circuit tegangan daya, penanganan korosi kena cairan, atau reballing chipset GPU menggunakan stasiun rework BGA presisi laboratorium standar ESD-safe.',
                'price_min' => 450000,
                'price_max' => 1600000,
                'warranty_days' => 60,
                'stamp_reward' => 2,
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
                'service_stamp_count' => 10,
                'free_service_voucher' => 1,
                'member_tier' => 'Workstation',
            ]
        );

        // Akun Member Contoh untuk pengujian loyalitas
        User::updateOrCreate(
            ['email' => 'member@fafakomputer.com'],
            [
                'name' => 'Budi Gamer Santoso',
                'username' => 'budigamer',
                'phone_wa' => '085711223344',
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'service_stamp_count' => 8,
                'free_service_voucher' => 0,
                'member_tier' => 'Pro Gamer',
            ]
        );
    }
}

