<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\InvoiceModel;
use App\Models\PesananModel;

class Cart extends BaseController
{
    public function index(): string
    {
        $cart  = session()->get('cart') ?? [];
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['harga'] * $item['qty'];
        }

        return view('shop/cart', [
            'title' => 'Keranjang Belanja — Toko Online CI4',
            'cart'  => $cart,
            'total' => $total,
        ]);
    }

    public function add(int $id)
    {
        $barang = (new BarangModel())->find($id);
        if (! $barang) {
            return redirect()->to('/')->with('error', 'Barang tidak ditemukan.');
        }
        if ((int) $barang['stok'] <= 0) {
            return redirect()->back()->with('error', 'Maaf, stok barang sedang habis.');
        }

        $cart = session()->get('cart') ?? [];
        if (isset($cart[$id])) {
            if ($cart[$id]['qty'] < (int) $barang['stok']) {
                $cart[$id]['qty']++;
            }
        } else {
            $cart[$id] = [
                'id_brg'   => (int) $barang['id_brg'],
                'nama_brg' => $barang['nama_brg'],
                'harga'    => (int) $barang['harga'],
                'gambar'   => $barang['gambar'],
                'stok'     => (int) $barang['stok'],
                'qty'      => 1,
            ];
        }

        session()->set('cart', $cart);
        return redirect()->back()->with('success', $barang['nama_brg'] . ' ditambahkan ke keranjang!');
    }

    public function update()
    {
        $qtyMap = (array) $this->request->getPost('qty');
        $cart   = session()->get('cart') ?? [];

        foreach ($qtyMap as $id => $qty) {
            $id  = (int) $id;
            $qty = (int) $qty;
            if (isset($cart[$id])) {
                if ($qty <= 0) {
                    unset($cart[$id]);
                } else {
                    $cart[$id]['qty'] = min($qty, $cart[$id]['stok']);
                }
            }
        }

        session()->set('cart', $cart);
        return redirect()->to('/cart')->with('success', 'Keranjang belanja diperbarui.');
    }

    public function remove(int $id)
    {
        $cart = session()->get('cart') ?? [];
        unset($cart[$id]);
        session()->set('cart', $cart);
        return redirect()->to('/cart')->with('success', 'Item dihapus dari keranjang.');
    }

    public function clear()
    {
        session()->remove('cart');
        return redirect()->to('/cart')->with('success', 'Keranjang belanja dikosongkan.');
    }

    public function checkout()
    {
        $cart = session()->get('cart') ?? [];
        if (empty($cart)) {
            return redirect()->to('/')->with('error', 'Keranjang belanja Anda masih kosong.');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['harga'] * $item['qty'];
        }

        return view('shop/checkout', [
            'title' => 'Checkout Pembayaran — Toko Online CI4',
            'cart'  => $cart,
            'total' => $total,
        ]);
    }

    public function processOrder()
    {
        $cart = session()->get('cart') ?? [];
        if (empty($cart)) {
            return redirect()->to('/')->with('error', 'Keranjang belanja kosong.');
        }

        if (! $this->validate([
            'nama'   => 'required|min_length[2]',
            'alamat' => 'required|min_length[5]',
        ])) {
            return redirect()->back()->withInput()->with('error', 'Nama pemesan dan alamat lengkap wajib diisi.');
        }

        $invoiceModel = new InvoiceModel();
        $pesananModel = new PesananModel();
        $barangModel  = new BarangModel();

        $now        = date('Y-m-d H:i:s');
        $batasBayar = date('Y-m-d H:i:s', strtotime('+1 day'));

        $invoiceId = $invoiceModel->insert([
            'nama'              => trim((string) $this->request->getPost('nama')),
            'alamat'            => trim((string) $this->request->getPost('alamat')),
            'jasa_pengiriman'   => $this->request->getPost('jasa_pengiriman') ?: 'JNE Reguler',
            'metode_pembayaran' => $this->request->getPost('metode_pembayaran') ?: 'Transfer BCA',
            'tgl_pesan'         => $now,
            'batas_bayar'       => $batasBayar,
            'status'            => 'Menunggu Pembayaran',
        ]);

        foreach ($cart as $item) {
            $pesananModel->insert([
                'id_invoice' => $invoiceId,
                'id_brg'     => $item['id_brg'],
                'nama_brg'   => $item['nama_brg'],
                'jumlah'     => $item['qty'],
                'harga'      => $item['harga'],
            ]);

            $brg = $barangModel->find($item['id_brg']);
            if ($brg) {
                $barangModel->update($item['id_brg'], [
                    'stok' => max(0, (int) $brg['stok'] - (int) $item['qty']),
                ]);
            }
        }

        session()->remove('cart');
        return redirect()->to('/order/success/' . $invoiceId);
    }

    public function success(int $invoiceId)
    {
        $invoice = (new InvoiceModel())->find($invoiceId);
        if (! $invoice) {
            return redirect()->to('/');
        }

        $items = (new PesananModel())->getByInvoice($invoiceId);
        return view('shop/order_success', [
            'title'   => 'Pesanan Berhasil — Toko Online CI4',
            'invoice' => $invoice,
            'items'   => $items,
        ]);
    }
}
