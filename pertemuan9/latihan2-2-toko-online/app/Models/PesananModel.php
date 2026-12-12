<?php

namespace App\Models;

use CodeIgniter\Model;

class PesananModel extends Model
{
    protected $table         = 'tb_pesanan';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['id_invoice', 'id_brg', 'nama_brg', 'jumlah', 'harga'];

    public function getByInvoice(int $invoiceId): array
    {
        return $this->where('id_invoice', $invoiceId)->findAll();
    }

    public function getTotalRevenue(): int
    {
        $row = $this->select('SUM(jumlah * harga) AS total')->first();
        return (int) ($row['total'] ?? 0);
    }
}
