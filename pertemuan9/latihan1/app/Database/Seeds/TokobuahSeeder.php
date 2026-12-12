<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TokobuahSeeder extends Seeder
{
    public function run()
    {
        // Seed default users
        $users = [
            [
                'username'   => 'admin',
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'email'      => 'admin@tokobuah.id',
                'full_name'  => 'Administrator Tokobuah',
                'phone'      => '081234567890',
                'role'       => 'admin',
                'is_active'  => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username'   => 'dwinanda',
                'password'   => password_hash('pbkk2026', PASSWORD_DEFAULT),
                'email'      => 'dwinanda@its.ac.id',
                'full_name'  => 'Dwinanda Rakhish Baley',
                'phone'      => '081987654321',
                'role'       => 'admin',
                'is_active'  => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        foreach ($users as $user) {
            $exists = $this->db->table('users')->where('username', $user['username'])->countAllResults();
            if ($exists === 0) {
                $this->db->table('users')->insert($user);
            }
        }

        // Seed sample products
        $products = [
            [
                'product_id'  => 'PRD-001',
                'name'        => 'Apel Fuji Premium',
                'price'       => 38000,
                'image'       => 'default.svg',
                'description' => 'Apel Fuji segar manis renyah, berat bersih 1 kg langsung dari kebun pilihan.',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'product_id'  => 'PRD-002',
                'name'        => 'Jeruk Sunkist Valencia',
                'price'       => 32000,
                'image'       => 'default.svg',
                'description' => 'Jeruk Sunkist kaya vitamin C, rasa manis segar cocok untuk jus dan konsumsi harian (1 kg).',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'product_id'  => 'PRD-003',
                'name'        => 'Mangga Harum Manis',
                'price'       => 28000,
                'image'       => 'default.svg',
                'description' => 'Mangga Harum Manis matang pohon khas Probolinggo, daging tebal dan harum (1 kg).',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'product_id'  => 'PRD-004',
                'name'        => 'Anggur Merah Seedless',
                'price'       => 55000,
                'image'       => 'default.svg',
                'description' => 'Anggur merah tanpa biji kualitas impor, manis dan renyah kemasan 500 gram.',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'product_id'  => 'PRD-005',
                'name'        => 'Alpukat Mentega Super',
                'price'       => 35000,
                'image'       => 'default.svg',
                'description' => 'Alpukat mentega pulen tidak berserat, matang merata (1 kg isi 3-4 buah).',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
        ];

        foreach ($products as $product) {
            $exists = $this->db->table('products')->where('product_id', $product['product_id'])->countAllResults();
            if ($exists === 0) {
                $this->db->table('products')->insert($product);
            }
        }
    }
}
