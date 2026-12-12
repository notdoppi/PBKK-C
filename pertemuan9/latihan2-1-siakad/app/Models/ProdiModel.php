<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdiModel extends Model
{
    protected $table         = 'prodi';
    protected $primaryKey    = 'id_prodi';
    protected $allowedFields = ['kode_prodi', 'nama_prodi', 'id_jurusan'];

    public function getWithJurusan(): array
    {
        return $this->select('prodi.*, jurusan.nama_jurusan, jurusan.kode_jurusan')
            ->join('jurusan', 'jurusan.id_jurusan = prodi.id_jurusan')
            ->orderBy('prodi.id_prodi', 'ASC')
            ->findAll();
    }
}
