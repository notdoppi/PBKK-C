<?php

namespace App\Controllers;

use App\Models\AddressModel;
use App\Models\CartItemModel;
use App\Models\CartModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\OrderStatusLogModel;
use App\Models\PaymentModel;
use App\Models\ShipmentModel;

class CheckoutController extends BaseController
{
    public const FLAT_SHIPPING_COST = 15000.00;

    public function index()
    {
        $userId        = (int) session()->get('user_id');
        $cartModel     = new CartModel();
        $cartItemModel = new CartItemModel();
        $addressModel  = new AddressModel();

        $cart  = $cartModel->getOrCreateForUser($userId);
        $items = $cartItemModel->getDetailedItems((int) $cart['id_cart']);

        if (empty($items)) {
            return redirect()->to('/cart')->with('error', 'Keranjang belanja masih kosong.');
        }

        $subtotal = 0.0;
        foreach ($items as &$item) {
            $item['subtotal'] = (float) $item['price'] * (int) $item['quantity'];
            $subtotal += $item['subtotal'];
        }
        unset($item);

        $addresses = $addressModel
            ->where('id_user', $userId)
            ->orderBy('is_default', 'DESC')
            ->orderBy('id_address', 'DESC')
            ->findAll();

        $shippingCost = self::FLAT_SHIPPING_COST;
        $total        = $subtotal + $shippingCost;

        return view('frontend/checkout', [
            'title'        => 'Checkout Pesanan - ShopEase',
            'items'        => $items,
            'addresses'    => $addresses,
            'subtotal'     => $subtotal,
            'shippingCost' => $shippingCost,
            'total'        => $total,
        ]);
    }

    public function process()
    {
        $userId        = (int) session()->get('user_id');
        $cartModel     = new CartModel();
        $cartItemModel = new CartItemModel();
        $addressModel  = new AddressModel();

        $cart      = $cartModel->getOrCreateForUser($userId);
        $cartItems = $cartItemModel->where('id_cart', $cart['id_cart'])->findAll();

        if (empty($cartItems)) {
            return redirect()->to('/cart')->with('error', 'Keranjang belanja Anda kosong.');
        }

        // Resolusi alamat pengiriman (pilih alamat tersimpan atau input baru)
        $addressId = $this->request->getPost('id_address');
        $recipientName   = '';
        $recipientPhone  = '';
        $shippingAddress = '';
        $resolvedAddrId  = null;

        if (! empty($addressId) && ctype_digit((string) $addressId)) {
            $addr = $addressModel
                ->where('id_address', (int) $addressId)
                ->where('id_user', $userId)
                ->first();

            if (! $addr) {
                return redirect()->back()->withInput()->with('error', 'Alamat pengiriman tidak valid.');
            }

            $resolvedAddrId  = (int) $addr['id_address'];
            $recipientName   = $addr['recipient_name'];
            $recipientPhone  = $addr['phone'];
            $shippingAddress = $addr['address'] . ', ' . $addr['city'] . ', ' . $addr['province'] . ' ' . $addr['postal_code'];
        } else {
            $rules = [
                'recipient_name' => 'required|min_length[3]|max_length[100]',
                'phone'          => 'required|min_length[8]|max_length[20]',
                'address'        => 'required|min_length[8]',
                'city'           => 'required|max_length[100]',
                'province'       => 'required|max_length[100]',
                'postal_code'    => 'required|max_length[15]',
            ];

            if (! $this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $recipientName  = trim((string) $this->request->getPost('recipient_name'));
            $recipientPhone = trim((string) $this->request->getPost('phone'));
            $addrText       = trim((string) $this->request->getPost('address'));
            $city           = trim((string) $this->request->getPost('city'));
            $province       = trim((string) $this->request->getPost('province'));
            $postalCode     = trim((string) $this->request->getPost('postal_code'));

            $resolvedAddrId = (int) $addressModel->insert([
                'id_user'        => $userId,
                'recipient_name' => $recipientName,
                'phone'          => $recipientPhone,
                'address'        => $addrText,
                'city'           => $city,
                'province'       => $province,
                'postal_code'    => $postalCode,
                'is_default'     => $addressModel->where('id_user', $userId)->countAllResults() === 0 ? 1 : 0,
            ], true);

            $shippingAddress = $addrText . ', ' . $city . ', ' . $province . ' ' . $postalCode;
        }

        $paymentMethod = trim((string) ($this->request->getPost('payment_method') ?: 'Transfer Bank BCA'));
        $notes         = trim((string) $this->request->getPost('notes')) ?: null;

        // BR-004, BR-005, BR-009, BR-010: Validasi ulang stok, hitung harga di backend, simpan snapshot dalam transaksi DB
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $orderSubtotal = 0.0;
            $preparedItems = [];

            foreach ($cartItems as $ci) {
                $qty = (int) $ci['quantity'];
                if ($qty < 1) {
                    throw new \RuntimeException('Kuantitas item tidak valid.');
                }

                // Row locking (FOR UPDATE) mencegah race condition / overselling
                $product = $db->query(
                    'SELECT * FROM products WHERE id_product = ? FOR UPDATE',
                    [(int) $ci['id_product']]
                )->getRowArray();

                if (! $product || $product['status'] !== 'tersedia') {
                    $pName = $product['name'] ?? ('ID #' . $ci['id_product']);
                    throw new \RuntimeException('Produk "' . $pName . '" sudah tidak tersedia.');
                }

                if ((int) $product['stock'] < $qty) {
                    throw new \RuntimeException(
                        'Stok produk "' . $product['name'] . '" tidak mencukupi (tersedia: ' . (int) $product['stock'] . ', diminta: ' . $qty . ').'
                    );
                }

                // Harga & subtotal SELALU dihitung dari database (abaikan nilai dari browser)
                $unitPrice    = (float) $product['price'];
                $itemSubtotal = round($unitPrice * $qty, 2);
                $orderSubtotal += $itemSubtotal;

                $preparedItems[] = [
                    'id_product'   => (int) $product['id_product'],
                    'product_name' => $product['name'],
                    'price'        => $unitPrice,
                    'quantity'     => $qty,
                    'subtotal'     => $itemSubtotal,
                    'new_stock'    => (int) $product['stock'] - $qty,
                ];
            }

            $shippingCost = self::FLAT_SHIPPING_COST;
            $grandTotal   = round($orderSubtotal + $shippingCost, 2);
            $orderNumber  = OrderModel::generateOrderNumber();
            $now          = date('Y-m-d H:i:s');

            $orderModel = new OrderModel();
            $orderId    = (int) $orderModel->insert([
                'id_user'          => $userId,
                'id_address'       => $resolvedAddrId,
                'order_number'     => $orderNumber,
                'order_date'       => $now,
                'recipient_name'   => $recipientName,
                'recipient_phone'  => $recipientPhone,
                'shipping_address' => $shippingAddress,
                'subtotal'         => $orderSubtotal,
                'shipping_cost'    => $shippingCost,
                'total'            => $grandTotal,
                'order_status'     => 'pending_payment',
                'notes'            => $notes,
            ], true);

            $orderItemModel = new OrderItemModel();
            foreach ($preparedItems as $pi) {
                $orderItemModel->insert([
                    'id_order'     => $orderId,
                    'id_product'   => $pi['id_product'],
                    'product_name' => $pi['product_name'],
                    'price'        => $pi['price'],
                    'quantity'     => $pi['quantity'],
                    'subtotal'     => $pi['subtotal'],
                ]);

                // Kurangi stok produk saat pesanan dikonfirmasi
                $db->table('products')
                    ->where('id_product', $pi['id_product'])
                    ->update([
                        'stock'      => $pi['new_stock'],
                        'updated_at' => $now,
                    ]);
            }

            // Buat record pembayaran & pengiriman awal
            (new PaymentModel())->insert([
                'id_order'       => $orderId,
                'method'         => $paymentMethod,
                'amount'         => $grandTotal,
                'payment_status' => 'unpaid',
            ]);

            (new ShipmentModel())->insert([
                'id_order'        => $orderId,
                'shipment_status' => 'pending',
            ]);

            (new OrderStatusLogModel())->record(
                $orderId,
                null,
                'pending_payment',
                $userId,
                'Pesanan dibuat melalui checkout (' . $orderNumber . ').'
            );

            // Kosongkan keranjang customer
            $cartItemModel->where('id_cart', $cart['id_cart'])->delete();

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi database gagal diproses.');
            }

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->to('/cart')->with('error', $e->getMessage());
        }

        return redirect()->to('/orders/' . $orderId)
            ->with('success', 'Pesanan ' . $orderNumber . ' berhasil dibuat! Silakan lakukan pembayaran dan unggah bukti transfer.');
    }
}
