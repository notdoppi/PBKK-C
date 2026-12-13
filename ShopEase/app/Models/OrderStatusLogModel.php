<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderStatusLogModel extends Model
{
    protected $table            = 'order_status_logs';
    protected $primaryKey       = 'id_log';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'id_order',
        'old_status',
        'new_status',
        'changed_by',
        'note',
        'created_at',
    ];

    protected $useTimestamps = true;
    protected $updatedField  = '';

    public function record(int $orderId, ?string $oldStatus, string $newStatus, ?int $changedBy, ?string $note = null): void
    {
        $this->insert([
            'id_order'   => $orderId,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'changed_by' => $changedBy,
            'note'       => $note,
        ]);
    }
}
