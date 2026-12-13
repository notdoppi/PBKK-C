<?php

if (! function_exists('format_rupiah')) {
    function format_rupiah(float|int|string|null $amount): string
    {
        return 'Rp ' . number_format((float) ($amount ?? 0), 0, ',', '.');
    }
}

if (! function_exists('order_status_meta')) {
    function order_status_meta(string $status): array
    {
        $map = [
            'pending_payment'      => ['label' => 'Menunggu Pembayaran', 'class' => 'bg-warning text-dark'],
            'waiting_verification' => ['label' => 'Menunggu Verifikasi', 'class' => 'bg-info text-dark'],
            'processing'           => ['label' => 'Diproses', 'class' => 'bg-primary'],
            'shipped'              => ['label' => 'Dikirim', 'class' => 'bg-indigo text-white'],
            'completed'            => ['label' => 'Selesai', 'class' => 'bg-success'],
            'cancelled'            => ['label' => 'Dibatalkan', 'class' => 'bg-danger'],
        ];

        return $map[$status] ?? ['label' => ucfirst(str_replace('_', ' ', $status)), 'class' => 'bg-secondary'];
    }
}

if (! function_exists('payment_status_meta')) {
    function payment_status_meta(string $status): array
    {
        $map = [
            'unpaid'    => ['label' => 'Belum Dibayar', 'class' => 'bg-secondary'],
            'submitted' => ['label' => 'Bukti Diunggah', 'class' => 'bg-info text-dark'],
            'verified'  => ['label' => 'Terverifikasi', 'class' => 'bg-success'],
            'rejected'  => ['label' => 'Ditolak', 'class' => 'bg-danger'],
        ];

        return $map[$status] ?? ['label' => ucfirst($status), 'class' => 'bg-secondary'];
    }
}

if (! function_exists('shipment_status_meta')) {
    function shipment_status_meta(string $status): array
    {
        $map = [
            'pending'   => ['label' => 'Belum Dikemas', 'class' => 'bg-secondary'],
            'packed'    => ['label' => 'Sedang Dikemas', 'class' => 'bg-warning text-dark'],
            'shipped'   => ['label' => 'Dalam Pengiriman', 'class' => 'bg-primary'],
            'delivered' => ['label' => 'Diterima', 'class' => 'bg-success'],
        ];

        return $map[$status] ?? ['label' => ucfirst($status), 'class' => 'bg-secondary'];
    }
}

if (! function_exists('product_image_url')) {
    function product_image_url(?string $filename): string
    {
        if (! empty($filename) && is_file(FCPATH . 'uploads/products/' . $filename)) {
            return base_url('uploads/products/' . $filename);
        }

        return base_url('assets/img/placeholder-product.svg');
    }
}

if (! function_exists('cart_item_count')) {
    function cart_item_count(): int
    {
        $session = session();
        if (! $session->get('isLoggedIn') || $session->get('role') !== 'customer') {
            return 0;
        }

        $db   = \Config\Database::connect();
        $cart = $db->table('carts')->where('id_user', $session->get('user_id'))->get()->getRowArray();
        if (! $cart) {
            return 0;
        }

        $row = $db->table('cart_items')
            ->selectSum('quantity', 'total_qty')
            ->where('id_cart', $cart['id_cart'])
            ->get()
            ->getRowArray();

        return (int) ($row['total_qty'] ?? 0);
    }
}
