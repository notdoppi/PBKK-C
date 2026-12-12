<?php

namespace App\Models;

use CodeIgniter\Model;

class TahunAkademikModel extends Model
{
    protected $table         = 'tahun_akademik';
    protected $primaryKey    = 'id_thn_akad';
    protected $allowedFields = ['tahun_akademik', 'semester', 'status'];
}
