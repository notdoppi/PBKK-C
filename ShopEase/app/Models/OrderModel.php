<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table            = 'orders';
    protected $primaryKey       = 'id_order';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'id_user',
        'id_address',
        'order_number',
        'order_date',
        'recipient_name',
        'recipient_phone',
        'shipping_address',
        'subtotal',
        'shipping_cost',
        'total',
        'order_status',
        'notes',
    ];

    protected $useTimestamps = true;

    public static function generateOrderNumber(): string
    {
        return 'SE-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
    }
}
