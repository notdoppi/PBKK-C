<?php

namespace App\Models;

use CodeIgniter\Model;

class InvoiceModel extends Model
{
    protected $table         = 'tb_invoice';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['nama', 'alamat', 'jasa_pengiriman', 'metode_pembayaran', 'tgl_pesan', 'batas_bayar', 'status'];
}
