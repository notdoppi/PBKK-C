<?php

namespace App\Controllers;

use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\OrderStatusLogModel;
use App\Models\PaymentModel;
use App\Models\ShipmentModel;

class OrderController extends BaseController
{
    public function index()
    {
        $userId = (int) session()->get('user_id');

        $orderModel = new OrderModel();
        $orders     = $orderModel
            ->select('orders.*, payments.payment_status, shipments.shipment_status, shipments.courier, shipments.tracking_number')
            ->join('payments', 'payments.id_order = orders.id_order', 'left')
            ->join('shipments', 'shipments.id_order = orders.id_order', 'left')
            ->where('orders.id_user', $userId)
            ->orderBy('orders.id_order', 'DESC')
            ->paginate(10);

        return view('frontend/orders/index', [
            'title'  => 'Riwayat Pesanan - ShopEase',
            'orders' => $orders,
            'pager'  => $orderModel->pager,
        ]);
    }

    public function detail(int $orderId)
    {
        $userId     = (int) session()->get('user_id');
        $orderModel = new OrderModel();
        $order      = $orderModel->find($orderId);

        // BR-006 & AC-10: Customer hanya dapat melihat pesanan miliknya sendiri
        if (! $order || (int) $order['id_user'] !== $userId) {
            return redirect()->to('/orders')
                ->with('error', 'Pesanan tidak ditemukan atau Anda tidak memiliki akses ke pesanan tersebut.');
        }

        $items    = (new OrderItemModel())->where('id_order', $orderId)->findAll();
        $payment  = (new PaymentModel())->where('id_order', $orderId)->first();
        $shipment = (new ShipmentModel())->where('id_order', $orderId)->first();
        $logs     = (new OrderStatusLogModel())
            ->select('order_status_logs.*, users.name AS actor_name')
            ->join('users', 'users.id_user = order_status_logs.changed_by', 'left')
            ->where('order_status_logs.id_order', $orderId)
            ->orderBy('order_status_logs.id_log', 'DESC')
            ->findAll();

        return view('frontend/orders/detail', [
            'title'    => 'Detail Pesanan ' . $order['order_number'] . ' - ShopEase',
            'order'    => $order,
            'items'    => $items,
            'payment'  => $payment,
            'shipment' => $shipment,
            'logs'     => $logs,
        ]);
    }

    public function uploadPayment(int $orderId)
    {
        $userId     = (int) session()->get('user_id');
        $orderModel = new OrderModel();
        $order      = $orderModel->find($orderId);

        if (! $order || (int) $order['id_user'] !== $userId) {
            return redirect()->to('/orders')->with('error', 'Akses ditolak.');
        }

        $paymentModel = new PaymentModel();
        $payment      = $paymentModel->where('id_order', $orderId)->first();

        if (! $payment || ! in_array($payment['payment_status'], ['unpaid', 'rejected'], true)) {
            return redirect()->back()->with('error', 'Status pembayaran saat ini tidak mengizinkan unggah bukti ulang.');
        }

        if ($order['order_status'] === 'cancelled') {
            return redirect()->back()->with('error', 'Pesanan yang telah dibatalkan tidak dapat dibayar.');
        }

        $file = $this->request->getFile('proof');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return redirect()->back()->with('error', 'Silakan pilih file bukti pembayaran yang valid.');
        }

        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
        $allowedExts  = ['jpg', 'jpeg', 'png', 'webp'];
        $ext          = strtolower($file->getClientExtension());

        if (! in_array($file->getMimeType(), $allowedMimes, true) || ! in_array($ext, $allowedExts, true)) {
            return redirect()->back()->with('error', 'Format bukti pembayaran harus JPG, PNG, atau WEBP.');
        }

        if ($file->getSizeByUnit('mb') > 2) {
            return redirect()->back()->with('error', 'Ukuran file bukti pembayaran maksimal 2 MB.');
        }

        $dir = FCPATH . 'uploads/payments/';
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        // Hapus bukti lama jika upload ulang setelah ditolak
        if (! empty($payment['proof_file']) && $payment['proof_file'] !== 'sample_proof_transfer.png') {
            $oldPath = $dir . $payment['proof_file'];
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
        }

        $filename = $file->getRandomName();
        $file->move($dir, $filename);

        $oldStatus = $order['order_status'];
        $method    = trim((string) ($this->request->getPost('method') ?: $payment['method']));

        $db = \Config\Database::connect();
        $db->transStart();

        $paymentModel->update($payment['id_payment'], [
            'method'           => $method,
            'proof_file'       => $filename,
            'payment_status'   => 'submitted',
            'rejection_reason' => null,
        ]);

        $orderModel->update($orderId, [
            'order_status' => 'waiting_verification',
        ]);

        (new OrderStatusLogModel())->record(
            $orderId,
            $oldStatus,
            'waiting_verification',
            $userId,
            'Customer mengunggah bukti pembayaran (' . $method . ').'
        );

        $db->transComplete();

        return redirect()->to('/orders/' . $orderId)
            ->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi administrator.');
    }

    public function confirmReceived(int $orderId)
    {
        $userId     = (int) session()->get('user_id');
        $orderModel = new OrderModel();
        $order      = $orderModel->find($orderId);

        if (! $order || (int) $order['id_user'] !== $userId) {
            return redirect()->to('/orders')->with('error', 'Akses ditolak.');
        }

        if ($order['order_status'] !== 'shipped') {
            return redirect()->back()->with('error', 'Hanya pesanan berstatus Dikirim yang dapat dikonfirmasi diterima.');
        }

        $now = date('Y-m-d H:i:s');
        $db  = \Config\Database::connect();
        $db->transStart();

        $orderModel->update($orderId, ['order_status' => 'completed']);

        $shipmentModel = new ShipmentModel();
        $shipment      = $shipmentModel->where('id_order', $orderId)->first();
        if ($shipment) {
            $shipmentModel->update($shipment['id_shipment'], [
                'shipment_status' => 'delivered',
                'delivered_at'    => $now,
                'updated_by'      => $userId,
            ]);
        }

        (new OrderStatusLogModel())->record(
            $orderId,
            'shipped',
            'completed',
            $userId,
            'Customer mengonfirmasi pesanan telah diterima.'
        );

        $db->transComplete();

        return redirect()->to('/orders/' . $orderId)
            ->with('success', 'Terima kasih! Pesanan telah ditandai Selesai.');
    }
}
