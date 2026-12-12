<?php

namespace App\Models;

use CodeIgniter\Model;

class DosenModel extends Model
{
    protected $table         = 'dosen';
    protected $primaryKey    = 'id_dosen';
    protected $allowedFields = ['nidn', 'nama_dosen', 'alamat', 'jenis_kelamin', 'email', 'telp', 'id_prodi'];

    public function getWithProdi(): array
    {
        return $this->select('dosen.*, prodi.nama_prodi')
            ->join('prodi', 'prodi.id_prodi = dosen.id_prodi')
            ->orderBy('dosen.nama_dosen', 'ASC')
            ->findAll();
    }
}
