<?php

namespace App\Controllers\Operator;

use App\Controllers\BaseController;

class DashboardController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $stats = [
            'to_process'  => $db->table('orders')->where('order_status', 'processing')->countAllResults(),
            'shipped'     => $db->table('orders')->where('order_status', 'shipped')->countAllResults(),
            'completed'   => $db->table('orders')->where('order_status', 'completed')->countAllResults(),
            'low_stock'   => $db->table('products')->where('stock <=', 5)->countAllResults(),
        ];

        $processingOrders = $db->table('orders')
            ->select('orders.*, users.name AS customer_name, shipments.shipment_status, shipments.courier, shipments.tracking_number')
            ->join('users', 'users.id_user = orders.id_user')
            ->join('shipments', 'shipments.id_order = orders.id_order', 'left')
            ->whereIn('orders.order_status', ['processing', 'shipped'])
            ->orderBy('orders.order_date', 'ASC')
            ->limit(10)
            ->get()
            ->getResultArray();

        $lowStockProducts = $db->table('products')
            ->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id_category = products.id_category')
            ->where('products.stock <=', 5)
            ->orderBy('products.stock', 'ASC')
            ->limit(8)
            ->get()
            ->getResultArray();

        return view('operator/dashboard', [
            'title'            => 'Dashboard Operator Toko - ShopEase',
            'stats'            => $stats,
            'processingOrders' => $processingOrders,
            'lowStockProducts' => $lowStockProducts,
        ]);
    }
}
