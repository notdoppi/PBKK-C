<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class ReportController extends BaseController
{
    public function index()
    {
        $startDate = (string) ($this->request->getGet('start_date') ?: date('Y-m-01'));
        $endDate   = (string) ($this->request->getGet('end_date') ?: date('Y-m-d'));
        $status    = (string) ($this->request->getGet('status') ?? '');

        $db = \Config\Database::connect();

        $builder = $db->table('orders')
            ->select('orders.*, users.name AS customer_name, payments.payment_status')
            ->join('users', 'users.id_user = orders.id_user')
            ->join('payments', 'payments.id_order = orders.id_order', 'left')
            ->where('DATE(orders.order_date) >=', $startDate)
            ->where('DATE(orders.order_date) <=', $endDate);

        if ($status !== '') {
            $builder->where('orders.order_status', $status);
        }

        $orders = $builder->orderBy('orders.order_date', 'DESC')->get()->getResultArray();

        // Hitung ringkasan periode
        $totalOrders     = count($orders);
        $validRevenue    = 0.0;
        $validOrderCount = 0;
        $dailyMap        = [];

        foreach ($orders as $ord) {
            $isPaid = in_array($ord['order_status'], ['processing', 'shipped', 'completed'], true);
            if ($isPaid) {
                $validRevenue += (float) $ord['total'];
                $validOrderCount++;
                $day = date('Y-m-d', strtotime($ord['order_date']));
                $dailyMap[$day] = ($dailyMap[$day] ?? 0.0) + (float) $ord['total'];
            }
        }
        ksort($dailyMap);

        // Export CSV bila diminta
        if ($this->request->getGet('export') === 'csv') {
            $csvLines = ["No Pesanan,Tanggal,Customer,Status Pesanan,Status Bayar,Subtotal,Ongkir,Total"];
            foreach ($orders as $o) {
                $csvLines[] = sprintf(
                    '"%s","%s","%s","%s","%s",%.2f,%.2f,%.2f',
                    $o['order_number'],
                    $o['order_date'],
                    str_replace('"', '""', $o['customer_name']),
                    $o['order_status'],
                    $o['payment_status'] ?? 'unpaid',
                    (float) $o['subtotal'],
                    (float) $o['shipping_cost'],
                    (float) $o['total']
                );
            }

            return $this->response
                ->setHeader('Content-Type', 'text/csv; charset=utf-8')
                ->setHeader('Content-Disposition', 'attachment; filename="laporan-penjualan-' . $startDate . '-sd-' . $endDate . '.csv"')
                ->setBody(implode("\n", $csvLines));
        }

        return view('admin/reports/index', [
            'title'           => 'Laporan Penjualan - ShopEase',
            'orders'          => $orders,
            'startDate'       => $startDate,
            'endDate'         => $endDate,
            'status'          => $status,
            'totalOrders'     => $totalOrders,
            'validOrderCount' => $validOrderCount,
            'validRevenue'    => $validRevenue,
            'avgOrderValue'   => $validOrderCount > 0 ? ($validRevenue / $validOrderCount) : 0,
            'dailyMap'        => $dailyMap,
        ]);
    }
}
