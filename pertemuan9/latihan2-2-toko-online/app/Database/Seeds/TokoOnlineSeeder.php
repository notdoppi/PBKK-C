<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TokoOnlineSeeder extends Seeder
{
    public function run()
    {
        // Users
        $users = [
            [
                'nama'       => 'Admin Toko Online',
                'username'   => 'admin',
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'role_id'    => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama'       => 'Dwinanda Customer',
                'username'   => 'customer',
                'password'   => password_hash('customer123', PASSWORD_DEFAULT),
                'role_id'    => 2,
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];
        foreach ($users as $u) {
            if ($this->db->table('users')->where('username', $u['username'])->countAllResults() === 0) {
                $this->db->table('users')->insert($u);
            }
        }

        // Products
        if ($this->db->table('tb_barang')->countAllResults() === 0) {
            $this->db->table('tb_barang')->insertBatch([
                [
                    'nama_brg'   => 'Laptop Ultrabook Pro 14"',
                    'keterangan' => 'Laptop ringan dengan prosesor generasi terbaru, RAM 16GB, SSD 512GB NVMe untuk produktivitas dan coding.',
                    'kategori'   => 'Elektronik',
                    'harga'      => 11500000,
                    'stok'       => 12,
                    'gambar'     => 'default.svg',
                ],
                [
                    'nama_brg'   => 'Headphone Wireless ANC',
                    'keterangan' => 'Headphone Bluetooth Active Noise Cancelling dengan daya tahan baterai hingga 35 jam.',
                    'kategori'   => 'Elektronik',
                    'harga'      => 1450000,
                    'stok'       => 25,
                    'gambar'     => 'default.svg',
                ],
                [
                    'nama_brg'   => 'Kemeja Flanel Casual Pria',
                    'keterangan' => 'Bahan katun flanel lembut, nyaman dipakai kuliah maupun santai. Tersedia ukuran M, L, XL.',
                    'kategori'   => 'Pakaian Pria',
                    'harga'      => 185000,
                    'stok'       => 40,
                    'gambar'     => 'default.svg',
                ],
                [
                    'nama_brg'   => 'Jaket Parka Wanita Waterproof',
                    'keterangan' => 'Jaket parka stylish tahan angin dan gerimis dengan lapisan dalam fleece hangat.',
                    'kategori'   => 'Pakaian Wanita',
                    'harga'      => 320000,
                    'stok'       => 18,
                    'gambar'     => 'default.svg',
                ],
                [
                    'nama_brg'   => 'Sepatu Lari Carbon Foam',
                    'keterangan' => 'Sepatu olahraga ringan dengan bantalan responsif, cocok untuk jogging harian dan maraton.',
                    'kategori'   => 'Peralatan Olahraga',
                    'harga'      => 690000,
                    'stok'       => 20,
                    'gambar'     => 'default.svg',
                ],
                [
                    'nama_brg'   => 'Mechanical Keyboard 75% RGB',
                    'keterangan' => 'Keyboard mekanikal hot-swappable dengan tactile switch dan koneksi triple mode (USB-C, BT, 2.4GHz).',
                    'kategori'   => 'Elektronik',
                    'harga'      => 850000,
                    'stok'       => 15,
                    'gambar'     => 'default.svg',
                ],
            ]);
        }

        // Sample Invoice
        if ($this->db->table('tb_invoice')->countAllResults() === 0) {
            $now = date('Y-m-d H:i:s');
            $this->db->table('tb_invoice')->insert([
                'nama'              => 'Dwinanda Rakhish Baley',
                'alamat'            => 'Jl. Teknik Kimia, Keputih, Sukolilo, Surabaya',
                'jasa_pengiriman'   => 'JNE Reguler',
                'metode_pembayaran' => 'Transfer BCA',
                'tgl_pesan'         => $now,
                'batas_bayar'       => date('Y-m-d H:i:s', strtotime('+1 day')),
                'status'            => 'Diproses',
            ]);
            $invoiceId = $this->db->insertID();
            $brg = $this->db->table('tb_barang')->get()->getFirstRow('array');
            if ($brg) {
                $this->db->table('tb_pesanan')->insert([
                    'id_invoice' => $invoiceId,
                    'id_brg'     => $brg['id_brg'],
                    'nama_brg'   => $brg['nama_brg'],
                    'jumlah'     => 1,
                    'harga'      => $brg['harga'],
                ]);
            }
        }
    }
}
