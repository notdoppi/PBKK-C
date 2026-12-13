<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class DashboardController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        // Statistik Utama (Praktikum 11)
        $totalProducts  = $db->table('products')->countAllResults();
        $totalCustomers = $db->table('users')->where('role', 'customer')->countAllResults();
        $totalOrders    = $db->table('orders')->countAllResults();

        $salesRow = $db->table('orders')
            ->selectSum('total', 'total_sales')
            ->whereIn('order_status', ['processing', 'shipped', 'completed'])
            ->get()
            ->getRowArray();
        $totalSales = (float) ($salesRow['total_sales'] ?? 0);

        $pendingOrders = $db->table('orders')
            ->where('order_status', 'pending_payment')
            ->countAllResults();

        $pendingPayments = $db->table('payments')
            ->where('payment_status', 'submitted')
            ->countAllResults();

        // Laporan penjualan harian untuk Chart.js
        $dailySales = $db->query(
            "SELECT DATE(order_date) AS tanggal, COUNT(*) AS jumlah_transaksi, SUM(total) AS penjualan
             FROM orders
             WHERE order_status IN ('processing', 'shipped', 'completed')
             GROUP BY DATE(order_date)
             ORDER BY tanggal ASC
             LIMIT 14"
        )->getResultArray();

        // Distribusi status pesanan untuk Chart.js
        $statusDist = $db->query(
            "SELECT order_status, COUNT(*) AS jumlah
             FROM orders
             GROUP BY order_status"
        )->getResultArray();

        // Produk terlaris
        $topProducts = $db->query(
            "SELECT oi.product_name, SUM(oi.quantity) AS total_qty, SUM(oi.subtotal) AS total_revenue
             FROM order_items oi
             JOIN orders o ON o.id_order = oi.id_order
             WHERE o.order_status IN ('processing', 'shipped', 'completed')
             GROUP BY oi.product_name
             ORDER BY total_qty DESC
             LIMIT 5"
        )->getResultArray();

        // Transaksi terbaru
        $recentOrders = $db->table('orders')
            ->select('orders.*, users.name AS customer_name, payments.payment_status')
            ->join('users', 'users.id_user = orders.id_user')
            ->join('payments', 'payments.id_order = orders.id_order', 'left')
            ->orderBy('orders.id_order', 'DESC')
            ->limit(8)
            ->get()
            ->getResultArray();

        return view('admin/dashboard', [
            'title'           => 'Dashboard Administrator - ShopEase',
            'stats'           => [
                'total_products'   => $totalProducts,
                'total_customers'  => $totalCustomers,
                'total_orders'     => $totalOrders,
                'total_sales'      => $totalSales,
                'pending_orders'   => $pendingOrders,
                'pending_payments' => $pendingPayments,
            ],
            'dailySales'   => $dailySales,
            'statusDist'   => $statusDist,
            'topProducts'  => $topProducts,
            'recentOrders' => $recentOrders,
        ]);
    }
}
