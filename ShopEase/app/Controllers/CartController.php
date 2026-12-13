<?php

namespace App\Controllers;

use App\Models\CartItemModel;
use App\Models\CartModel;
use App\Models\ProductModel;

class CartController extends BaseController
{
    protected CartModel $cartModel;
    protected CartItemModel $cartItemModel;
    protected ProductModel $productModel;

    public function __construct()
    {
        $this->cartModel     = new CartModel();
        $this->cartItemModel = new CartItemModel();
        $this->productModel  = new ProductModel();
    }

    public function index()
    {
        $userId = (int) session()->get('user_id');
        $cart   = $this->cartModel->getOrCreateForUser($userId);
        $items  = $this->cartItemModel->getDetailedItems((int) $cart['id_cart']);

        $total = 0.0;
        foreach ($items as &$item) {
            $item['subtotal'] = (float) $item['price'] * (int) $item['quantity'];
            $total += $item['subtotal'];
        }
        unset($item);

        return view('frontend/cart', [
            'title' => 'Keranjang Belanja - ShopEase',
            'items' => $items,
            'total' => $total,
        ]);
    }

    public function add()
    {
        $productId = (int) $this->request->getPost('product_id');
        $quantity  = (int) $this->request->getPost('quantity');

        if ($quantity < 1) {
            return redirect()->back()->with('error', 'Jumlah produk minimal 1.');
        }

        $product = $this->productModel
            ->where('status', 'tersedia')
            ->find($productId);

        if (! $product) {
            return redirect()->back()->with('error', 'Produk tidak tersedia atau tidak ditemukan.');
        }

        $userId = (int) session()->get('user_id');
        $cart   = $this->cartModel->getOrCreateForUser($userId);

        $existing = $this->cartItemModel
            ->where('id_cart', $cart['id_cart'])
            ->where('id_product', $productId)
            ->first();

        $newQty = $existing ? ((int) $existing['quantity'] + $quantity) : $quantity;

        if ($newQty > (int) $product['stock']) {
            return redirect()->back()
                ->with('error', 'Stok tidak mencukupi. Stok tersedia saat ini: ' . (int) $product['stock']);
        }

        if ($existing) {
            $this->cartItemModel->update($existing['id_cart_item'], [
                'quantity' => $newQty,
            ]);
        } else {
            $this->cartItemModel->insert([
                'id_cart'    => $cart['id_cart'],
                'id_product' => $productId,
                'quantity'   => $newQty,
            ]);
        }

        return redirect()->to('/cart')->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(int $itemId)
    {
        $quantity = (int) $this->request->getPost('quantity');
        if ($quantity < 1) {
            return redirect()->back()->with('error', 'Kuantitas minimal adalah 1.');
        }

        $userId = (int) session()->get('user_id');
        $cart   = $this->cartModel->getOrCreateForUser($userId);

        $item = $this->cartItemModel
            ->where('id_cart_item', $itemId)
            ->where('id_cart', $cart['id_cart'])
            ->first();

        if (! $item) {
            return redirect()->to('/cart')->with('error', 'Item keranjang tidak ditemukan.');
        }

        $product = $this->productModel
            ->where('status', 'tersedia')
            ->find($item['id_product']);

        if (! $product) {
            return redirect()->to('/cart')->with('error', 'Produk sudah tidak tersedia.');
        }

        if ($quantity > (int) $product['stock']) {
            return redirect()->to('/cart')
                ->with('error', 'Jumlah melebihi stok tersedia (' . (int) $product['stock'] . ').');
        }

        $this->cartItemModel->update($itemId, ['quantity' => $quantity]);

        return redirect()->to('/cart')->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    public function remove(int $itemId)
    {
        $userId = (int) session()->get('user_id');
        $cart   = $this->cartModel->getOrCreateForUser($userId);

        $item = $this->cartItemModel
            ->where('id_cart_item', $itemId)
            ->where('id_cart', $cart['id_cart'])
            ->first();

        if (! $item) {
            return redirect()->to('/cart')->with('error', 'Item keranjang tidak ditemukan.');
        }

        $this->cartItemModel->delete($itemId);

        return redirect()->to('/cart')->with('success', 'Item berhasil dihapus dari keranjang.');
    }
}
