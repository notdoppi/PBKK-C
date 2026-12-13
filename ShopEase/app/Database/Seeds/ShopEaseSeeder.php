<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ShopEaseSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // Ensure upload directories exist
        $productUploadDir = FCPATH . 'uploads/products/';
        $paymentUploadDir = FCPATH . 'uploads/payments/';
        if (! is_dir($productUploadDir)) {
            mkdir($productUploadDir, 0755, true);
        }
        if (! is_dir($paymentUploadDir)) {
            mkdir($paymentUploadDir, 0755, true);
        }

        // 1. Seed Users (1 Admin, 1 Operator, 2 Customers)
        $users = [
            [
                'name'       => 'Administrator ShopEase',
                'email'      => 'admin@shopease.com',
                'password'   => password_hash('Admin123!', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'phone'      => '081100001111',
                'address'    => 'Jl. Teknik Kimia No. 1, Sukolilo, Surabaya',
                'is_active'  => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Operator Gudang ShopEase',
                'email'      => 'operator@shopease.com',
                'password'   => password_hash('Operator123!', PASSWORD_DEFAULT),
                'role'       => 'operator',
                'phone'      => '081200002222',
                'address'    => 'Jl. Arief Rahman Hakim No. 45, Surabaya',
                'is_active'  => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Budi Santoso',
                'email'      => 'budi@shopease.com',
                'password'   => password_hash('Customer123!', PASSWORD_DEFAULT),
                'role'       => 'customer',
                'phone'      => '081312345678',
                'address'    => 'Jl. Dharmahusada Indah No. 12, Surabaya',
                'is_active'  => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Siti Aminah',
                'email'      => 'siti@shopease.com',
                'password'   => password_hash('Customer123!', PASSWORD_DEFAULT),
                'role'       => 'customer',
                'phone'      => '085698765432',
                'address'    => 'Jl. Raya Darmo No. 88, Surabaya',
                'is_active'  => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($users as $u) {
            $exists = $this->db->table('users')->where('email', $u['email'])->get()->getRowArray();
            if (! $exists) {
                $this->db->table('users')->insert($u);
            }
        }

        $admin    = $this->db->table('users')->where('email', 'admin@shopease.com')->get()->getRowArray();
        $operator = $this->db->table('users')->where('email', 'operator@shopease.com')->get()->getRowArray();
        $budi     = $this->db->table('users')->where('email', 'budi@shopease.com')->get()->getRowArray();
        $siti     = $this->db->table('users')->where('email', 'siti@shopease.com')->get()->getRowArray();

        // 2. Seed Categories (5 categories >= minimum 3)
        $categories = [
            ['name' => 'Elektronik', 'slug' => 'elektronik', 'description' => 'Perangkat elektronik, audio, dan gadget modern berkualitas tinggi.', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Fashion', 'slug' => 'fashion', 'description' => 'Koleksi pakaian, jaket, dan sepatu kasual terkini.', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Aksesoris', 'slug' => 'aksesoris', 'description' => 'Jam tangan, tas, dompet, dan pelengkap gaya harian.', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Olahraga', 'slug' => 'olahraga', 'description' => 'Perlengkapan fitness, lari, dan aktivitas luar ruangan.', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Rumah Tangga', 'slug' => 'rumah-tangga', 'description' => 'Peralatan rumah tangga dan dekorasi fungsional minimalis.', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ];

        $catIds = [];
        foreach ($categories as $c) {
            $exists = $this->db->table('categories')->where('slug', $c['slug'])->get()->getRowArray();
            if (! $exists) {
                $this->db->table('categories')->insert($c);
                $catIds[$c['slug']] = $this->db->insertID();
            } else {
                $catIds[$c['slug']] = $exists['id_category'];
            }
        }

        // 3. Seed 16 Products (>= minimum 15 for Final Project)
        $products = [
            ['elektronik', 'Wireless Headphone Pro', 'wireless-headphone-pro', 'Headphone Bluetooth 5.3 dengan Active Noise Cancellation dan daya tahan baterai 40 jam.', 349000, 25, 'tersedia', [37, 99, 235]],
            ['elektronik', 'Mechanical Keyboard RGB', 'mechanical-keyboard-rgb', 'Keyboard mekanikal 75% hot-swappable dengan switch tactile dan lampu latar RGB.', 525000, 18, 'tersedia', [79, 70, 229]],
            ['elektronik', 'Mouse Wireless Ergonomis', 'mouse-wireless-ergonomis', 'Mouse nirkabel dual-mode Bluetooth & 2.4GHz dengan sensor presisi 4000 DPI.', 185000, 30, 'tersedia', [14, 165, 233]],
            ['elektronik', 'Portable Bluetooth Speaker', 'portable-bluetooth-speaker', 'Speaker portabel tahan air IPX6 dengan bass mendalam untuk indoor maupun outdoor.', 279000, 14, 'tersedia', [6, 182, 212]],
            ['fashion', 'Sneakers Casual Urban', 'sneakers-casual-urban', 'Sepatu sneakers ringan berbahan mesh breathable dengan sol empuk untuk aktivitas harian.', 389000, 20, 'tersedia', [234, 88, 12]],
            ['fashion', 'Jaket Bomber Windbreaker', 'jaket-bomber-windbreaker', 'Jaket tahan angin berbahan parasut premium dengan lapisan dalam lembut dan kantong resleting.', 265000, 15, 'tersedia', [217, 119, 6]],
            ['fashion', 'Kemeja Linen Oversize', 'kemeja-linen-oversize', 'Kemeja katun linen adem dengan potongan modern cocok untuk gaya kasual maupun semi-formal.', 175000, 22, 'tersedia', [225, 29, 72]],
            ['fashion', 'Celana Chino Slim Fit', 'celana-chino-slim-fit', 'Celana panjang chino stretch nyaman dipakai sepanjang hari dengan jahitan rapi.', 219000, 4, 'tersedia', [190, 18, 60]], // Low stock
            ['aksesoris', 'Smart Watch Series S', 'smart-watch-series-s', 'Jam tangan pintar layar AMOLED 1.43 inci, monitor detak jantung, dan notifikasi pintar.', 499000, 12, 'tersedia', [124, 58, 237]],
            ['aksesoris', 'Tas Ransel Laptop 15.6"', 'tas-ransel-laptop-15', 'Backpack anti-air dengan kompartemen khusus laptop 15.6 inci dan port pengisian USB.', 295000, 19, 'tersedia', [147, 51, 234]],
            ['aksesoris', 'Dompet Kulit Minimalis', 'dompet-kulit-minimalis', 'Dompet slim berbahan kulit sintetis premium dengan perlindungan RFID blocking.', 125000, 35, 'tersedia', [168, 85, 247]],
            ['olahraga', 'Matras Yoga Anti-Slip 8mm', 'matras-yoga-anti-slip', 'Matras yoga TPE ramah lingkungan ketebalan 8mm dilengkapi tali pembawa praktis.', 165000, 24, 'tersedia', [22, 163, 74]],
            ['olahraga', 'Botol Minum Insulated 750ml', 'botol-minum-insulated-750ml', 'Tumbler stainless steel vacuum insulated menjaga suhu dingin 24 jam dan panas 12 jam.', 149000, 3, 'tersedia', [5, 150, 105]], // Low stock
            ['olahraga', 'Resistance Band Set 5 Level', 'resistance-band-set', 'Set 5 pita elastis latihan kekuatan otot dengan kantong penyimpanan portabel.', 115000, 0, 'tersedia', [13, 148, 136]], // Out of stock
            ['rumah-tangga', 'Lampu Meja LED Minimalis', 'lampu-meja-led-minimalis', 'Lampu belajar LED touch dimmer 3 mode warna ramah mata dengan desain elegan.', 159000, 16, 'tersedia', [71, 85, 105]],
            ['rumah-tangga', 'Coffee French Press 600ml (Arsip)', 'coffee-french-press-600ml', 'Alat seduh kopi kaca borosilikat tahan panas (produk nonaktif untuk pengujian BR-002).', 135000, 8, 'tidak_tersedia', [100, 116, 139]], // Inactive product for BR-002 testing
        ];

        $productIds = [];
        foreach ($products as $p) {
            [$catSlug, $name, $slug, $desc, $price, $stock, $status, $rgb] = $p;
            $exists = $this->db->table('products')->where('slug', $slug)->get()->getRowArray();
            if (! $exists) {
                $this->db->table('products')->insert([
                    'id_category' => $catIds[$catSlug],
                    'name'        => $name,
                    'slug'        => $slug,
                    'description' => $desc,
                    'price'       => $price,
                    'stock'       => $stock,
                    'status'      => $status,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]);
                $pid = $this->db->insertID();
                $productIds[$slug] = $pid;

                // Generate a crisp PNG product thumbnail with GD
                $filename = $slug . '.png';
                $this->generateProductPng($productUploadDir . $filename, $name, strtoupper($catSlug), $rgb);

                $this->db->table('product_images')->insert([
                    'id_product' => $pid,
                    'image'      => $filename,
                    'is_primary' => 1,
                    'created_at' => $now,
                ]);
            } else {
                $productIds[$slug] = $exists['id_product'];
            }
        }

        // 4. Seed Customer Addresses
        $budiAddrId = null;
        $sitiAddrId = null;

        if ($budi) {
            $addr = $this->db->table('addresses')->where('id_user', $budi['id_user'])->get()->getRowArray();
            if (! $addr) {
                $this->db->table('addresses')->insert([
                    'id_user'        => $budi['id_user'],
                    'recipient_name' => 'Budi Santoso',
                    'phone'          => '081312345678',
                    'address'        => 'Jl. Dharmahusada Indah No. 12, Mulyorejo',
                    'city'           => 'Surabaya',
                    'province'       => 'Jawa Timur',
                    'postal_code'    => '60115',
                    'is_default'     => 1,
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ]);
                $budiAddrId = $this->db->insertID();
            } else {
                $budiAddrId = $addr['id_address'];
            }
        }

        if ($siti) {
            $addr = $this->db->table('addresses')->where('id_user', $siti['id_user'])->get()->getRowArray();
            if (! $addr) {
                $this->db->table('addresses')->insert([
                    'id_user'        => $siti['id_user'],
                    'recipient_name' => 'Siti Aminah',
                    'phone'          => '085698765432',
                    'address'        => 'Jl. Raya Darmo No. 88, Wonokromo',
                    'city'           => 'Surabaya',
                    'province'       => 'Jawa Timur',
                    'postal_code'    => '60241',
                    'is_default'     => 1,
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ]);
                $sitiAddrId = $this->db->insertID();
            } else {
                $sitiAddrId = $addr['id_address'];
            }
        }

        // 5. Seed Sample Orders, Items, Payments, Shipments, and Status Logs (for Dashboard & Reports)
        if ($this->db->table('orders')->countAllResults() === 0 && $budi && $siti) {
            // Generate a sample payment proof PNG
            $sampleProof = 'sample_proof_transfer.png';
            $this->generateProductPng($paymentUploadDir . $sampleProof, 'BUKTI TRANSFER BANK', 'VERIFIED RECEIPT', [16, 185, 129]);

            $sampleOrders = [
                [
                    'user'          => $budi,
                    'address_id'    => $budiAddrId,
                    'order_number'  => 'SE-' . date('Ymd', strtotime('-4 days')) . '-0001',
                    'order_date'    => date('Y-m-d 10:15:00', strtotime('-4 days')),
                    'items'         => [
                        ['wireless-headphone-pro', 'Wireless Headphone Pro', 349000, 1],
                        ['mouse-wireless-ergonomis', 'Mouse Wireless Ergonomis', 185000, 2],
                    ],
                    'shipping_cost' => 15000,
                    'order_status'  => 'completed',
                    'pay_status'    => 'verified',
                    'proof'         => $sampleProof,
                    'ship_status'   => 'delivered',
                    'courier'       => 'JNE Reguler',
                    'tracking'      => 'JNE8823100491',
                ],
                [
                    'user'          => $siti,
                    'address_id'    => $sitiAddrId,
                    'order_number'  => 'SE-' . date('Ymd', strtotime('-2 days')) . '-0002',
                    'order_date'    => date('Y-m-d 14:30:00', strtotime('-2 days')),
                    'items'         => [
                        ['sneakers-casual-urban', 'Sneakers Casual Urban', 389000, 1],
                        ['smart-watch-series-s', 'Smart Watch Series S', 499000, 1],
                    ],
                    'shipping_cost' => 15000,
                    'order_status'  => 'shipped',
                    'pay_status'    => 'verified',
                    'proof'         => $sampleProof,
                    'ship_status'   => 'shipped',
                    'courier'       => 'J&T Express',
                    'tracking'      => 'JP9904412038',
                ],
                [
                    'user'          => $budi,
                    'address_id'    => $budiAddrId,
                    'order_number'  => 'SE-' . date('Ymd', strtotime('-1 days')) . '-0003',
                    'order_date'    => date('Y-m-d 09:45:00', strtotime('-1 days')),
                    'items'         => [
                        ['mechanical-keyboard-rgb', 'Mechanical Keyboard RGB', 525000, 1],
                    ],
                    'shipping_cost' => 15000,
                    'order_status'  => 'processing',
                    'pay_status'    => 'verified',
                    'proof'         => $sampleProof,
                    'ship_status'   => 'packed',
                    'courier'       => 'SiCepat REG',
                    'tracking'      => null,
                ],
                [
                    'user'          => $siti,
                    'address_id'    => $sitiAddrId,
                    'order_number'  => 'SE-' . date('Ymd') . '-0004',
                    'order_date'    => date('Y-m-d H:i:s', strtotime('-2 hours')),
                    'items'         => [
                        ['tas-ransel-laptop-15', 'Tas Ransel Laptop 15.6"', 295000, 1],
                        ['dompet-kulit-minimalis', 'Dompet Kulit Minimalis', 125000, 1],
                    ],
                    'shipping_cost' => 15000,
                    'order_status'  => 'waiting_verification',
                    'pay_status'    => 'submitted',
                    'proof'         => $sampleProof,
                    'ship_status'   => 'pending',
                    'courier'       => null,
                    'tracking'      => null,
                ],
            ];

            foreach ($sampleOrders as $so) {
                $subtotal = 0;
                foreach ($so['items'] as $it) {
                    $subtotal += $it[2] * $it[3];
                }
                $total = $subtotal + $so['shipping_cost'];

                $this->db->table('orders')->insert([
                    'id_user'          => $so['user']['id_user'],
                    'id_address'       => $so['address_id'],
                    'order_number'     => $so['order_number'],
                    'order_date'       => $so['order_date'],
                    'recipient_name'   => $so['user']['name'],
                    'recipient_phone'  => $so['user']['phone'],
                    'shipping_address' => $so['user']['address'] . ', Surabaya, Jawa Timur',
                    'subtotal'         => $subtotal,
                    'shipping_cost'    => $so['shipping_cost'],
                    'total'            => $total,
                    'order_status'     => $so['order_status'],
                    'notes'            => 'Pesanan contoh untuk demonstrasi ShopEase.',
                    'created_at'       => $so['order_date'],
                    'updated_at'       => $so['order_date'],
                ]);
                $orderId = $this->db->insertID();

                foreach ($so['items'] as $it) {
                    $this->db->table('order_items')->insert([
                        'id_order'     => $orderId,
                        'id_product'   => $productIds[$it[0]] ?? null,
                        'product_name' => $it[1],
                        'price'        => $it[2],
                        'quantity'     => $it[3],
                        'subtotal'     => $it[2] * $it[3],
                        'created_at'   => $so['order_date'],
                    ]);
                }

                $this->db->table('payments')->insert([
                    'id_order'       => $orderId,
                    'method'         => 'Transfer Bank BCA',
                    'amount'         => $total,
                    'proof_file'     => $so['proof'],
                    'payment_status' => $so['pay_status'],
                    'verified_by'    => $so['pay_status'] === 'verified' ? ($admin['id_user'] ?? null) : null,
                    'verified_at'    => $so['pay_status'] === 'verified' ? $so['order_date'] : null,
                    'created_at'     => $so['order_date'],
                    'updated_at'     => $so['order_date'],
                ]);

                $this->db->table('shipments')->insert([
                    'id_order'        => $orderId,
                    'courier'         => $so['courier'],
                    'tracking_number' => $so['tracking'],
                    'shipment_status' => $so['ship_status'],
                    'shipped_at'      => in_array($so['ship_status'], ['shipped', 'delivered'], true) ? $so['order_date'] : null,
                    'delivered_at'    => $so['ship_status'] === 'delivered' ? $now : null,
                    'updated_by'      => $so['ship_status'] !== 'pending' ? ($operator['id_user'] ?? null) : null,
                    'created_at'      => $so['order_date'],
                    'updated_at'      => $so['order_date'],
                ]);

                $this->db->table('order_status_logs')->insert([
                    'id_order'   => $orderId,
                    'old_status' => null,
                    'new_status' => $so['order_status'],
                    'changed_by' => $admin['id_user'] ?? null,
                    'note'       => 'Data transaksi awal (seeder).',
                    'created_at' => $so['order_date'],
                ]);
            }
        }
    }

    private function generateProductPng(string $path, string $title, string $badge, array $rgb): void
    {
        if (is_file($path) || ! function_exists('imagecreatetruecolor')) {
            return;
        }

        $w = 640;
        $h = 480;
        $img = imagecreatetruecolor($w, $h);

        $bgStart = $rgb;
        $bgEnd   = [max(0, $rgb[0] - 45), max(0, $rgb[1] - 45), max(0, $rgb[2] - 45)];

        for ($y = 0; $y < $h; $y++) {
            $ratio = $y / $h;
            $r = (int) ($bgStart[0] * (1 - $ratio) + $bgEnd[0] * $ratio);
            $g = (int) ($bgStart[1] * (1 - $ratio) + $bgEnd[1] * $ratio);
            $b = (int) ($bgStart[2] * (1 - $ratio) + $bgEnd[2] * $ratio);
            $col = imagecolorallocate($img, $r, $g, $b);
            imageline($img, 0, $y, $w, $y, $col);
        }

        // Decorative subtle circles
        $accent = imagecolorallocatealpha($img, 255, 255, 255, 112);
        imagefilledellipse($img, 540, 90, 260, 260, $accent);
        imagefilledellipse($img, 90, 410, 220, 220, $accent);

        // Card container
        $cardBg = imagecolorallocatealpha($img, 255, 255, 255, 105);
        imagefilledrectangle($img, 48, 130, $w - 48, $h - 110, $cardBg);

        $white = imagecolorallocate($img, 255, 255, 255);
        $light = imagecolorallocate($img, 235, 245, 255);

        // Brand & Category badge
        imagestring($img, 3, 72, 152, 'SHOPEASE  |  ' . $badge, $light);

        // Wrap product title
        $lines = explode("\n", wordwrap($title, 28, "\n"));
        $yPos  = 210;
        foreach ($lines as $line) {
            imagestring($img, 5, 72, $yPos, $line, $white);
            $yPos += 28;
        }

        imagestring($img, 2, 72, $h - 140, 'Official Catalog Image - ShopEase Store', $light);

        imagepng($img, $path);
        imagedestroy($img);
    }
}
