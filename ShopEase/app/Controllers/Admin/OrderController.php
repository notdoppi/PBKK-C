<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\OrderStatusLogModel;
use App\Models\PaymentModel;
use App\Models\ShipmentModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class OrderController extends BaseController
{
    public function index()
    {
        $status  = (string) ($this->request->getGet('status') ?? '');
        $keyword = trim((string) $this->request->getGet('q'));

        $orderModel = new OrderModel();
        $query      = $orderModel
            ->select('orders.*, users.name AS customer_name, users.email AS customer_email, payments.payment_status, shipments.shipment_status, shipments.courier, shipments.tracking_number')
            ->join('users', 'users.id_user = orders.id_user')
            ->join('payments', 'payments.id_order = orders.id_order', 'left')
            ->join('shipments', 'shipments.id_order = orders.id_order', 'left');

        if ($status !== '') {
            $query->where('orders.order_status', $status);
        }

        if ($keyword !== '') {
            $query->groupStart()
                ->like('orders.order_number', $keyword)
                ->orLike('users.name', $keyword)
                ->orLike('orders.recipient_name', $keyword)
                ->groupEnd();
        }

        $orders = $query->orderBy('orders.id_order', 'DESC')->paginate(12);

        return view('admin/orders/index', [
            'title'   => 'Manajemen Pesanan & Pengiriman - ShopEase',
            'orders'  => $orders,
            'pager'   => $orderModel->pager,
            'filters' => ['status' => $status, 'q' => $keyword],
        ]);
    }

    public function detail(int $orderId)
    {
        $orderModel = new OrderModel();
        $order      = $orderModel
            ->select('orders.*, users.name AS customer_name, users.email AS customer_email')
            ->join('users', 'users.id_user = orders.id_user')
            ->where('orders.id_order', $orderId)
            ->first();

        if (! $order) {
            throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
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

        return view('admin/orders/detail', [
            'title'    => 'Detail Pesanan ' . $order['order_number'] . ' - ShopEase',
            'order'    => $order,
            'items'    => $items,
            'payment'  => $payment,
            'shipment' => $shipment,
            'logs'     => $logs,
        ]);
    }

    public function updateShipment(int $orderId)
    {
        $orderModel = new OrderModel();
        $order      = $orderModel->find($orderId);
        if (! $order) {
            return redirect()->back()->with('error', 'Pesanan tidak ditemukan.');
        }

        // Validasi transisi status: pengiriman hanya dapat diproses setelah pembayaran verified
        $payment = (new PaymentModel())->where('id_order', $orderId)->first();
        if (! $payment || $payment['payment_status'] !== 'verified') {
            return redirect()->back()->with('error', 'Pengiriman hanya dapat diperbarui setelah pembayaran diverifikasi.');
        }

        if ($order['order_status'] === 'cancelled') {
            return redirect()->back()->with('error', 'Pesanan yang dibatalkan tidak dapat dikirim.');
        }

        $rules = [
            'shipment_status' => 'required|in_list[pending,packed,shipped,delivered]',
            'courier'         => 'permit_empty|max_length[100]',
            'tracking_number' => 'permit_empty|max_length[100]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $shipStatus     = (string) $this->request->getPost('shipment_status');
        $courier        = trim((string) $this->request->getPost('courier')) ?: null;
        $trackingNumber = trim((string) $this->request->getPost('tracking_number')) ?: null;

        if ($shipStatus === 'shipped' && (empty($courier) || empty($trackingNumber))) {
            return redirect()->back()->withInput()
                ->with('error', 'Kurir dan nomor resi wajib diisi saat status pengiriman diubah ke Dikirim.');
        }

        $actorId       = (int) session()->get('user_id');
        $now           = date('Y-m-d H:i:s');
        $shipmentModel = new ShipmentModel();
        $shipment      = $shipmentModel->where('id_order', $orderId)->first();

        $shipData = [
            'courier'         => $courier,
            'tracking_number' => $trackingNumber,
            'shipment_status' => $shipStatus,
            'updated_by'      => $actorId,
        ];

        if ($shipStatus === 'shipped' && empty($shipment['shipped_at'])) {
            $shipData['shipped_at'] = $now;
        }
        if ($shipStatus === 'delivered') {
            if (empty($shipment['shipped_at'])) {
                $shipData['shipped_at'] = $now;
            }
            $shipData['delivered_at'] = $now;
        }

        $newOrderStatus = match ($shipStatus) {
            'shipped'   => 'shipped',
            'delivered' => 'completed',
            default     => 'processing',
        };

        $db = \Config\Database::connect();
        $db->transStart();

        if ($shipment) {
            $shipmentModel->update($shipment['id_shipment'], $shipData);
        } else {
            $shipData['id_order'] = $orderId;
            $shipmentModel->insert($shipData);
        }

        $oldStatus = $order['order_status'];
        $orderModel->update($orderId, ['order_status' => $newOrderStatus]);

        $note = 'Status pengiriman diperbarui ke "' . $shipStatus . '"';
        if ($courier) {
            $note .= ' (' . $courier . ($trackingNumber ? ' - Resi: ' . $trackingNumber : '') . ')';
        }
        (new OrderStatusLogModel())->record($orderId, $oldStatus, $newOrderStatus, $actorId, $note);

        $db->transComplete();

        return redirect()->to('/admin/orders/' . $orderId)
            ->with('success', 'Data pengiriman dan status pesanan berhasil diperbarui.');
    }

    public function cancel(int $orderId)
    {
        // Hanya admin yang boleh membatalkan pesanan (BR-011: jangan hapus fisik pesanan berbayar)
        $orderModel = new OrderModel();
        $order      = $orderModel->find($orderId);
        if (! $order) {
            return redirect()->back()->with('error', 'Pesanan tidak ditemukan.');
        }

        if (! in_array($order['order_status'], ['pending_payment', 'waiting_verification'], true)) {
            return redirect()->back()
                ->with('error', 'Pesanan yang sudah diproses/dibayar tidak dapat dibatalkan atau dihapus secara fisik.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $items = (new OrderItemModel())->where('id_order', $orderId)->findAll();
            foreach ($items as $item) {
                if (! empty($item['id_product'])) {
                    $db->query(
                        'UPDATE products SET stock = stock + ?, updated_at = ? WHERE id_product = ?',
                        [(int) $item['quantity'], date('Y-m-d H:i:s'), (int) $item['id_product']]
                    );
                }
            }

            $oldStatus = $order['order_status'];
            $orderModel->update($orderId, ['order_status' => 'cancelled']);

            (new OrderStatusLogModel())->record(
                $orderId,
                $oldStatus,
                'cancelled',
                (int) session()->get('user_id'),
                'Pesanan dibatalkan oleh administrator dan stok produk dikembalikan.'
            );

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Gagal membatalkan pesanan: ' . $e->getMessage());
        }

        return redirect()->to('/admin/orders/' . $orderId)
            ->with('success', 'Pesanan dibatalkan dan stok produk telah dikembalikan.');
    }
}
