<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\OrderStatusLogModel;
use App\Models\PaymentModel;

class PaymentController extends BaseController
{
    public function index()
    {
        $status       = (string) ($this->request->getGet('status') ?? '');
        $paymentModel = new PaymentModel();

        $query = $paymentModel
            ->select('payments.*, orders.order_number, orders.order_status, orders.order_date, users.name AS customer_name, verifier.name AS verifier_name')
            ->join('orders', 'orders.id_order = payments.id_order')
            ->join('users', 'users.id_user = orders.id_user')
            ->join('users AS verifier', 'verifier.id_user = payments.verified_by', 'left');

        if ($status !== '') {
            $query->where('payments.payment_status', $status);
        }

        $payments = $query->orderBy('payments.id_payment', 'DESC')->paginate(12);

        return view('admin/payments/index', [
            'title'    => 'Verifikasi Pembayaran - ShopEase',
            'payments' => $payments,
            'pager'    => $paymentModel->pager,
            'status'   => $status,
        ]);
    }

    public function approve(int $paymentId)
    {
        $paymentModel = new PaymentModel();
        $payment      = $paymentModel->find($paymentId);

        if (! $payment) {
            return redirect()->back()->with('error', 'Data pembayaran tidak ditemukan.');
        }

        if ($payment['payment_status'] !== 'submitted') {
            return redirect()->back()->with('error', 'Hanya bukti pembayaran berstatus Menunggu Verifikasi yang dapat disetujui.');
        }

        $orderModel = new OrderModel();
        $order      = $orderModel->find($payment['id_order']);
        if (! $order) {
            return redirect()->back()->with('error', 'Pesanan terkait tidak ditemukan.');
        }

        $adminId = (int) session()->get('user_id');
        $now     = date('Y-m-d H:i:s');

        $db = \Config\Database::connect();
        $db->transStart();

        $paymentModel->update($paymentId, [
            'payment_status'   => 'verified',
            'rejection_reason' => null,
            'verified_by'      => $adminId,
            'verified_at'      => $now,
        ]);

        $oldStatus = $order['order_status'];
        $orderModel->update($order['id_order'], [
            'order_status' => 'processing',
        ]);

        (new OrderStatusLogModel())->record(
            (int) $order['id_order'],
            $oldStatus,
            'processing',
            $adminId,
            'Pembayaran diverifikasi & disetujui oleh administrator.'
        );

        $db->transComplete();

        return redirect()->back()->with('success', 'Pembayaran untuk pesanan ' . $order['order_number'] . ' berhasil diverifikasi.');
    }

    public function reject(int $paymentId)
    {
        $paymentModel = new PaymentModel();
        $payment      = $paymentModel->find($paymentId);

        if (! $payment) {
            return redirect()->back()->with('error', 'Data pembayaran tidak ditemukan.');
        }

        if ($payment['payment_status'] !== 'submitted') {
            return redirect()->back()->with('error', 'Hanya bukti pembayaran berstatus Menunggu Verifikasi yang dapat ditolak.');
        }

        $reason = trim((string) $this->request->getPost('rejection_reason'));
        if ($reason === '') {
            $reason = 'Bukti transfer tidak jelas atau nominal tidak sesuai. Mohon unggah ulang.';
        }

        $orderModel = new OrderModel();
        $order      = $orderModel->find($payment['id_order']);
        $adminId    = (int) session()->get('user_id');
        $now        = date('Y-m-d H:i:s');

        $db = \Config\Database::connect();
        $db->transStart();

        $paymentModel->update($paymentId, [
            'payment_status'   => 'rejected',
            'rejection_reason' => $reason,
            'verified_by'      => $adminId,
            'verified_at'      => $now,
        ]);

        if ($order) {
            $oldStatus = $order['order_status'];
            $orderModel->update($order['id_order'], [
                'order_status' => 'pending_payment',
            ]);

            (new OrderStatusLogModel())->record(
                (int) $order['id_order'],
                $oldStatus,
                'pending_payment',
                $adminId,
                'Pembayaran ditolak: ' . $reason
            );
        }

        $db->transComplete();

        return redirect()->back()->with('success', 'Bukti pembayaran ditolak. Customer dapat mengunggah ulang bukti baru.');
    }
}
