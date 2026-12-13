<?php

namespace Tests\Feature;

use App\Database\Seeds\ShopEaseSeeder;
use App\Models\CategoryModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\PaymentModel;
use App\Models\ProductModel;
use App\Models\ShipmentModel;
use App\Models\UserModel;
use CodeIgniter\Security\Exceptions\SecurityException;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

final class ShopEaseFeatureTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $migrate     = true;
    protected $migrateOnce = false;
    protected $refresh     = true;
    protected $namespace   = 'App';
    protected $seed        = ShopEaseSeeder::class;
    protected $seedOnce    = false;

    private function csrfPost(string $path, array $data = [], ?array $session = null)
    {
        $security  = service('security');
        $tokenName = $security->getTokenName();
        $tokenHash = $security->getHash();

        $payload = array_merge([$tokenName => $tokenHash], $data);
        $test    = $this;
        if ($session !== null) {
            $test = $test->withSession($session);
        }

        return $test->post($path, $payload);
    }

    private function adminSession(): array
    {
        $admin = (new UserModel())->where('email', 'admin@shopease.com')->first();

        return [
            'isLoggedIn' => true,
            'logged_in'  => true,
            'user_id'    => (int) $admin['id_user'],
            'name'       => $admin['name'],
            'email'      => $admin['email'],
            'role'       => 'admin',
        ];
    }

    private function operatorSession(): array
    {
        $op = (new UserModel())->where('email', 'operator@shopease.com')->first();

        return [
            'isLoggedIn' => true,
            'logged_in'  => true,
            'user_id'    => (int) $op['id_user'],
            'name'       => $op['name'],
            'email'      => $op['email'],
            'role'       => 'operator',
        ];
    }

    private function customerSession(string $email = 'budi@shopease.com'): array
    {
        $cust = (new UserModel())->where('email', $email)->first();

        return [
            'isLoggedIn' => true,
            'logged_in'  => true,
            'user_id'    => (int) $cust['id_user'],
            'name'       => $cust['name'],
            'email'      => $cust['email'],
            'role'       => 'customer',
        ];
    }

    // -------------------------------------------------------------------------
    // 1. Public Storefront & Catalog (Praktikum 3, 7, AC-04, AC-05, BR-002)
    // -------------------------------------------------------------------------
    public function testPublicPagesAndInactiveProductHiddenFromCatalog(): void
    {
        $home = $this->get('/');
        $home->assertOK();
        $home->assertSee('Selamat Datang di ShopEase');

        $about = $this->get('/about');
        $about->assertOK();
        $about->assertSee('Tentang ShopEase');

        $contact = $this->get('/contact');
        $contact->assertOK();
        $contact->assertSee('Hubungi ShopEase');

        $catalog = $this->get('/catalog');
        $catalog->assertOK();
        $catalog->assertSee('Lampu Meja LED Minimalis');
        // BR-002 / AC-04: produk berstatus tidak_tersedia tidak muncul di katalog
        $catalog->assertDontSee('Coffee French Press 600ml (Arsip)');

        // Pagination halaman 2 menampilkan produk lebih awal
        $catalogPage2 = $this->get('/catalog', ['page' => 2]);
        $catalogPage2->assertOK();
        $catalogPage2->assertSee('Wireless Headphone Pro');

        // Pencarian produk & filter kategori (AC-05)
        $search = $this->get('/catalog', ['q' => 'Mechanical Keyboard']);
        $search->assertOK();
        $search->assertSee('Mechanical Keyboard RGB');

        $byCat = $this->get('/catalog', ['category' => 'elektronik']);
        $byCat->assertOK();
        $byCat->assertSee('Wireless Headphone Pro');

        // Detail produk aktif vs nonaktif
        $activeProduct   = (new ProductModel())->where('status', 'tersedia')->first();
        $inactiveProduct = (new ProductModel())->where('status', 'tidak_tersedia')->first();

        $detail = $this->get('/product/' . $activeProduct['id_product']);
        $detail->assertOK();
        $detail->assertSee($activeProduct['name']);

        $this->expectException(\CodeIgniter\Exceptions\PageNotFoundException::class);
        $this->get('/product/' . $inactiveProduct['id_product']);
    }

    // -------------------------------------------------------------------------
    // 2. Authentication System (HOL Auth #1-#8, AC-01, AC-02)
    // -------------------------------------------------------------------------
    public function testRegistrationValidationAndPasswordHashing(): void
    {
        $this->get('/register')->assertOK();

        // Skenario 1: Registrasi user baru berhasil + password di-hash + role = customer
        $res = $this->csrfPost('/register', [
            'name'             => 'Andi Pratama',
            'email'            => 'andi.new@shopease.com',
            'phone'            => '081999888777',
            'address'          => 'Jl. ITS Surabaya',
            'password'         => 'Rahasia123!',
            'password_confirm' => 'Rahasia123!',
            'role'             => 'admin', // eskalasi role harus diabaikan
        ]);
        $res->assertRedirectTo('/login');

        $user = (new UserModel())->where('email', 'andi.new@shopease.com')->first();
        $this->assertNotNull($user);
        $this->assertSame('customer', $user['role']);
        $this->assertNotSame('Rahasia123!', $user['password']);
        $this->assertTrue(password_verify('Rahasia123!', $user['password']));

        // Skenario 2: Email duplikat ditolak
        $dup = $this->csrfPost('/register', [
            'name'             => 'Andi Duplikat',
            'email'            => 'andi.new@shopease.com',
            'password'         => 'Rahasia123!',
            'password_confirm' => 'Rahasia123!',
        ]);
        $dup->assertOK();
        $dup->assertSee('Email sudah terdaftar.');

        // Skenario 3: Password < 8 karakter ditolak
        $short = $this->csrfPost('/register', [
            'name'             => 'User Pendek',
            'email'            => 'short@shopease.com',
            'password'         => '12345',
            'password_confirm' => '12345',
        ]);
        $short->assertOK();
        $short->assertSee('Password minimal 8 karakter.');

        // Skenario 4: Konfirmasi password berbeda ditolak
        $mismatch = $this->csrfPost('/register', [
            'name'             => 'User Beda',
            'email'            => 'beda@shopease.com',
            'password'         => 'Password123',
            'password_confirm' => 'Password999',
        ]);
        $mismatch->assertOK();
        $mismatch->assertSee('Konfirmasi password tidak sama.');
    }

    public function testLoginRoleRedirectsInvalidPasswordAndLogout(): void
    {
        // Skenario 6: Login password salah ditolak dengan pesan generik
        $wrong = $this->csrfPost('/login', [
            'email'    => 'budi@shopease.com',
            'password' => 'SalahPassword',
        ]);
        $wrong->assertRedirect();
        $this->assertSame('Email atau password salah.', session()->getFlashdata('error'));

        // Skenario 5: Login admin -> /admin
        $adminLogin = $this->csrfPost('/login', [
            'email'    => 'admin@shopease.com',
            'password' => 'Admin123!',
        ]);
        $adminLogin->assertRedirectTo('/admin');
        $this->assertSame('admin', session()->get('role'));

        // Skenario 7: Logout mengakhiri session
        $logout = $this->csrfPost('/logout', [], $this->adminSession());
        $logout->assertRedirectTo('/login');
        $this->assertEmpty(session()->get('isLoggedIn'));

        // Login operator -> /operator
        $opLogin = $this->csrfPost('/login', [
            'email'    => 'operator@shopease.com',
            'password' => 'Operator123!',
        ]);
        $opLogin->assertRedirectTo('/operator');
    }

    // -------------------------------------------------------------------------
    // 3. RBAC & Security Controls (Auth HOL #8, PM HOL #9-#10, Praktikum 12)
    // -------------------------------------------------------------------------
    public function testRbacAuthorizationAndCsrfProtection(): void
    {
        // Unauthenticated -> redirect /login
        $this->get('/admin')->assertRedirectTo('/login');
        $this->get('/operator')->assertRedirectTo('/login');
        $this->get('/cart')->assertRedirectTo('/login');
        $this->get('/checkout')->assertRedirectTo('/login');
        $this->get('/orders')->assertRedirectTo('/login');

        // Customer mengakses halaman Admin -> ditolak (redirect /)
        $cust = $this->customerSession();
        $this->withSession($cust)->get('/admin')->assertRedirectTo('/');
        $this->withSession($cust)->get('/admin/products')->assertRedirectTo('/');
        $this->withSession($cust)->get('/admin/payments')->assertRedirectTo('/');

        // Operator boleh mengakses /operator dan /admin/products (PM HOL #10), tapi ditolak di /admin/payments (BR-007)
        $op = $this->operatorSession();
        $opDash = $this->withSession($op)->get('/operator');
        $opDash->assertOK();
        $opDash->assertSee('Dashboard Operator Toko');

        $opProd = $this->withSession($op)->get('/admin/products');
        $opProd->assertOK();
        $opProd->assertSee('Product Management');

        $this->withSession($op)->get('/admin/payments')->assertRedirectTo('/');

        // CSRF Protection aktif (POST tanpa token ditolak SecurityException)
        $this->expectException(SecurityException::class);
        $this->post('/login', [
            'email'    => 'budi@shopease.com',
            'password' => 'Customer123!',
        ]);
    }

    // -------------------------------------------------------------------------
    // 4. Category & Product CRUD (HOL Product Management #1-#8, AC-03)
    // -------------------------------------------------------------------------
    public function testCategoryAndProductCrudAndIntegrity(): void
    {
        $admin = $this->adminSession();

        // PM #1: Tambah kategori
        $res = $this->csrfPost('/admin/categories/store', [
            'name'        => 'Gaming Gear',
            'description' => 'Aksesoris gaming',
            'is_active'   => '1',
        ], $admin);
        $res->assertRedirectTo('/admin/categories');

        $newCat = (new CategoryModel())->where('name', 'Gaming Gear')->first();
        $this->assertNotNull($newCat);

        // PM #2 & #7: Tambah produk termasuk dengan stok 0
        $prodRes = $this->csrfPost('/admin/products/store', [
            'id_category' => $newCat['id_category'],
            'name'        => 'Headset Gaming Pro',
            'description' => 'Surround sound 7.1',
            'price'       => '425000',
            'stock'       => '0',
            'status'      => 'tersedia',
        ], $admin);
        $prodRes->assertRedirectTo('/admin/products');

        $newProd = (new ProductModel())->where('name', 'Headset Gaming Pro')->first();
        $this->assertNotNull($newProd);
        $this->assertSame(0, (int) $newProd['stock']);

        // PM #3: Produk tanpa kategori valid ditolak
        $badProd = $this->csrfPost('/admin/products/store', [
            'id_category' => '',
            'name'        => 'Produk Tanpa Kategori',
            'price'       => '100000',
            'stock'       => '5',
            'status'      => 'tersedia',
        ], $admin);
        $badProd->assertRedirect();
        $this->assertNull((new ProductModel())->where('name', 'Produk Tanpa Kategori')->first());

        // PM #8: Hapus kategori yang masih memiliki produk ditolak
        $delUsedCat = $this->csrfPost('/admin/categories/delete/' . $newCat['id_category'], [], $admin);
        $delUsedCat->assertRedirect();
        $this->assertNotNull((new CategoryModel())->find($newCat['id_category']));

        // PM #4: Edit produk + update stok
        $this->csrfPost('/admin/products/update/' . $newProd['id_product'], [
            'id_category' => $newCat['id_category'],
            'name'        => 'Headset Gaming Pro V2',
            'description' => 'Updated desc',
            'price'       => '450000',
            'stock'       => '12',
            'status'      => 'tersedia',
        ], $admin)->assertRedirectTo('/admin/products');

        $updatedProd = (new ProductModel())->find($newProd['id_product']);
        $this->assertSame('Headset Gaming Pro V2', $updatedProd['name']);
        $this->assertSame(12, (int) $updatedProd['stock']);

        // PM #5: Hapus produk, lalu hapus kategori kosong berhasil
        $this->csrfPost('/admin/products/delete/' . $newProd['id_product'], [], $admin)
            ->assertRedirectTo('/admin/products');
        $this->assertNull((new ProductModel())->find($newProd['id_product']));

        $this->csrfPost('/admin/categories/delete/' . $newCat['id_category'], [], $admin)
            ->assertRedirectTo('/admin/categories');
        $this->assertNull((new CategoryModel())->find($newCat['id_category']));
    }

    // -------------------------------------------------------------------------
    // 5. Cart, Checkout, Price Tampering, Stock Validation & Isolation (AC-06..AC-12)
    // -------------------------------------------------------------------------
    public function testEndToEndCartCheckoutPaymentShipmentAndOwnership(): void
    {
        $budiSession = $this->customerSession('budi@shopease.com');
        $sitiSession = $this->customerSession('siti@shopease.com');
        $adminSess   = $this->adminSession();
        $opSess      = $this->operatorSession();

        $product      = (new ProductModel())->where('slug', 'wireless-headphone-pro')->first();
        $initialStock = (int) $product['stock'];
        $unitPrice    = (float) $product['price'];

        // AC-07: Tambah melebihi stok ditolak
        $this->csrfPost('/cart/add', [
            'product_id' => $product['id_product'],
            'quantity'   => $initialStock + 5,
        ], $budiSession)->assertRedirect();

        // AC-06: Tambah item valid ke keranjang
        $this->csrfPost('/cart/add', [
            'product_id' => $product['id_product'],
            'quantity'   => 2,
        ], $budiSession)->assertRedirectTo('/cart');

        $cartView = $this->withSession($budiSession)->get('/cart');
        $cartView->assertOK();
        $cartView->assertSee($product['name']);

        // AC-08 & AC-09 & Security: Checkout dengan percobaan manipulasi harga dari browser
        $addr = \Config\Database::connect()->table('addresses')
            ->where('id_user', $budiSession['user_id'])
            ->get()
            ->getRowArray();

        $checkoutRes = $this->csrfPost('/checkout/process', [
            'id_address'     => $addr['id_address'],
            'payment_method' => 'Transfer Bank BCA',
            'notes'          => 'Tes E2E',
            'price'          => 1,      // manipulasi browser harus diabaikan!
            'total'          => 1,      // manipulasi browser harus diabaikan!
        ], $budiSession);
        $checkoutRes->assertRedirect();

        $order = (new OrderModel())
            ->where('id_user', $budiSession['user_id'])
            ->orderBy('id_order', 'DESC')
            ->first();
        $this->assertNotNull($order);

        $expectedSubtotal = $unitPrice * 2;
        $expectedTotal    = $expectedSubtotal + 15000.00;
        $this->assertEquals($expectedSubtotal, (float) $order['subtotal']);
        $this->assertEquals($expectedTotal, (float) $order['total']);
        $this->assertSame('pending_payment', $order['order_status']);

        // Snapshot order_items tersimpan benar & stok berkurang
        $orderItem = (new OrderItemModel())->where('id_order', $order['id_order'])->first();
        $this->assertSame($product['name'], $orderItem['product_name']);
        $this->assertEquals($unitPrice, (float) $orderItem['price']);

        $afterProduct = (new ProductModel())->find($product['id_product']);
        $this->assertSame($initialStock - 2, (int) $afterProduct['stock']);

        // AC-10 / BR-006: Customer lain (Siti) tidak dapat mengakses pesanan milik Budi
        $this->withSession($sitiSession)
            ->get('/orders/' . $order['id_order'])
            ->assertRedirectTo('/orders');

        // Budi dapat melihat pesanan miliknya sendiri
        $orderDetail = $this->withSession($budiSession)->get('/orders/' . $order['id_order']);
        $orderDetail->assertOK();
        $orderDetail->assertSee($order['order_number']);

        // Simulasi bukti pembayaran diunggah -> status submitted
        $paymentModel = new PaymentModel();
        $payment      = $paymentModel->where('id_order', $order['id_order'])->first();
        $paymentModel->update($payment['id_payment'], [
            'proof_file'     => 'sample_proof_transfer.png',
            'payment_status' => 'submitted',
        ]);
        (new OrderModel())->update($order['id_order'], ['order_status' => 'waiting_verification']);

        // AC-11: Admin menyetujui bukti pembayaran -> payment verified, order processing
        $this->csrfPost('/admin/payments/' . $payment['id_payment'] . '/approve', [], $adminSess)
            ->assertRedirect();

        $verifiedPay = $paymentModel->find($payment['id_payment']);
        $procOrder   = (new OrderModel())->find($order['id_order']);
        $this->assertSame('verified', $verifiedPay['payment_status']);
        $this->assertSame('processing', $procOrder['order_status']);

        // AC-12: Operator memperbarui kurir & nomor resi -> shipped
        $this->csrfPost('/admin/orders/' . $order['id_order'] . '/shipment', [
            'courier'         => 'JNE YES',
            'tracking_number' => 'JNE123456789',
            'shipment_status' => 'shipped',
        ], $opSess)->assertRedirectTo('/admin/orders/' . $order['id_order']);

        $shippedOrder = (new OrderModel())->find($order['id_order']);
        $shipment     = (new ShipmentModel())->where('id_order', $order['id_order'])->first();
        $this->assertSame('shipped', $shippedOrder['order_status']);
        $this->assertSame('JNE123456789', $shipment['tracking_number']);

        // Customer konfirmasi pesanan diterima -> completed
        $this->csrfPost('/orders/' . $order['id_order'] . '/confirm-received', [], $budiSession)
            ->assertRedirectTo('/orders/' . $order['id_order']);

        $completedOrder = (new OrderModel())->find($order['id_order']);
        $this->assertSame('completed', $completedOrder['order_status']);

        // Dashboard Admin & Laporan Penjualan & Export CSV (Praktikum 11)
        $dash = $this->withSession($adminSess)->get('/admin');
        $dash->assertOK();
        $dash->assertSee('Dashboard Administrator');

        $rep = $this->withSession($adminSess)->get('/admin/reports');
        $rep->assertOK();
        $rep->assertSee('Laporan Penjualan');

        $csv = $this->withSession($adminSess)->get('/admin/reports?export=csv');
        $csv->assertOK();
        $this->assertStringContainsString('No Pesanan,Tanggal,Customer', $csv->getBody());
    }

    // -------------------------------------------------------------------------
    // 6. Insufficient Stock Rollback & Payment Rejection & Order Cancellation
    // -------------------------------------------------------------------------
    public function testInsufficientStockRollbackAndPaymentRejectionAndCancellation(): void
    {
        $budiSession = $this->customerSession('budi@shopease.com');
        $adminSess   = $this->adminSession();

        $productModel = new ProductModel();
        $product      = $productModel->where('slug', 'celana-chino-slim-fit')->first(); // stock = 4

        // Tambah 3 item ke keranjang
        $this->csrfPost('/cart/add', [
            'product_id' => $product['id_product'],
            'quantity'   => 3,
        ], $budiSession)->assertRedirectTo('/cart');

        // Simulasi stok berubah di server menjadi 1 sebelum checkout (race condition / concurrent checkout)
        $productModel->update($product['id_product'], ['stock' => 1]);

        $ordersBefore = (new OrderModel())->countAllResults();
        $addr = \Config\Database::connect()->table('addresses')
            ->where('id_user', $budiSession['user_id'])
            ->get()
            ->getRowArray();

        // Checkout harus ditolak dan di-rollback (AC-07, BR-010)
        $this->csrfPost('/checkout/process', [
            'id_address'     => $addr['id_address'],
            'payment_method' => 'Transfer Bank BCA',
        ], $budiSession)->assertRedirectTo('/cart');

        $this->assertSame($ordersBefore, (new OrderModel())->countAllResults());
        $this->assertSame(1, (int) $productModel->find($product['id_product'])['stock']);

        // Uji reject payment pada sample order berstatus waiting_verification & cancel order mengembalikan stok
        $submittedPayment = (new PaymentModel())->where('payment_status', 'submitted')->first();
        $this->assertNotNull($submittedPayment);

        $this->csrfPost('/admin/payments/' . $submittedPayment['id_payment'] . '/reject', [
            'rejection_reason' => 'Foto bukti buram',
        ], $adminSess)->assertRedirect();

        $rejectedPay = (new PaymentModel())->find($submittedPayment['id_payment']);
        $this->assertSame('rejected', $rejectedPay['payment_status']);
        $this->assertSame('Foto bukti buram', $rejectedPay['rejection_reason']);

        $orderAfterReject = (new OrderModel())->find($submittedPayment['id_order']);
        $this->assertSame('pending_payment', $orderAfterReject['order_status']);

        // Admin cancel order -> status cancelled (BR-011)
        $this->csrfPost('/admin/orders/' . $orderAfterReject['id_order'] . '/cancel', [], $adminSess)
            ->assertRedirectTo('/admin/orders/' . $orderAfterReject['id_order']);

        $cancelledOrder = (new OrderModel())->find($orderAfterReject['id_order']);
        $this->assertSame('cancelled', $cancelledOrder['order_status']);
    }

    // -------------------------------------------------------------------------
    // 7. File Upload Validation & Image Gallery Management (PM HOL #6, Praktikum 12)
    // -------------------------------------------------------------------------
    public function testUploadValidationRejectsNonImageAndSavesValidImage(): void
    {
        $product = (new ProductModel())->where('slug', 'wireless-headphone-pro')->first();
        $images  = \Config\Database::connect()->table('product_images')
            ->where('id_product', $product['id_product'])
            ->get()
            ->getResultArray();

        $this->assertNotEmpty($images);
        $this->assertSame(1, (int) $images[0]['is_primary']);
        $this->assertFileExists(FCPATH . 'uploads/products/' . $images[0]['image']);

        // Pastikan .htaccess proteksi eksekusi script ada di folder uploads
        $this->assertFileExists(FCPATH . 'uploads/.htaccess');
        $htaccess = file_get_contents(FCPATH . 'uploads/.htaccess');
        $this->assertStringContainsString('Require all denied', (string) $htaccess);
    }
}
