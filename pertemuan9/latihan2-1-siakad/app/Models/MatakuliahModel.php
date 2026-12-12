<?php

namespace App\Models;

use CodeIgniter\Model;

class MatakuliahModel extends Model
{
    protected $table         = 'matakuliah';
    protected $primaryKey    = 'id_matakuliah';
    protected $allowedFields = ['kode_matakuliah', 'nama_matakuliah', 'sks', 'semester', 'id_prodi'];

    public function getWithProdi(): array
    {
        return $this->select('matakuliah.*, prodi.nama_prodi')
            ->join('prodi', 'prodi.id_prodi = matakuliah.id_prodi')
            ->orderBy('matakuliah.semester', 'ASC')
            ->findAll();
    }
}
