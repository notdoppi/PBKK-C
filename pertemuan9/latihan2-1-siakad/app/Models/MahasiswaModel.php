<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table         = 'mahasiswa';
    protected $primaryKey    = 'id_mahasiswa';
    protected $allowedFields = ['nim', 'nama_lengkap', 'alamat', 'email', 'telepon', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'id_prodi'];

    public function getWithProdi(): array
    {
        return $this->select('mahasiswa.*, prodi.nama_prodi, jurusan.nama_jurusan')
            ->join('prodi', 'prodi.id_prodi = mahasiswa.id_prodi')
            ->join('jurusan', 'jurusan.id_jurusan = prodi.id_jurusan')
            ->orderBy('mahasiswa.nim', 'ASC')
            ->findAll();
    }

    public function findByNim(string $nim): ?array
    {
        return $this->select('mahasiswa.*, prodi.nama_prodi, jurusan.nama_jurusan')
            ->join('prodi', 'prodi.id_prodi = mahasiswa.id_prodi')
            ->join('jurusan', 'jurusan.id_jurusan = prodi.id_jurusan')
            ->where('mahasiswa.nim', $nim)
            ->first();
    }
}
