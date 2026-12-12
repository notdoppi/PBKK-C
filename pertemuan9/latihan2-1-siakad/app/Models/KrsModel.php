<?php

namespace App\Models;

use CodeIgniter\Model;

class KrsModel extends Model
{
    protected $table         = 'krs';
    protected $primaryKey    = 'id_krs';
    protected $allowedFields = ['id_thn_akad', 'nim', 'id_matakuliah', 'nilai'];

    public const GRADE_WEIGHT = [
        'A'  => 4.0,
        'AB' => 3.5,
        'B'  => 3.0,
        'BC' => 2.5,
        'C'  => 2.0,
        'D'  => 1.0,
        'E'  => 0.0,
    ];

    public function getKrsByNimAndThn(string $nim, int $idThnAkad): array
    {
        return $this->select('krs.*, matakuliah.kode_matakuliah, matakuliah.nama_matakuliah, matakuliah.sks, matakuliah.semester')
            ->join('matakuliah', 'matakuliah.id_matakuliah = krs.id_matakuliah')
            ->where('krs.nim', $nim)
            ->where('krs.id_thn_akad', $idThnAkad)
            ->orderBy('matakuliah.kode_matakuliah', 'ASC')
            ->findAll();
    }

    public function getTranskripByNim(string $nim): array
    {
        return $this->select('krs.*, matakuliah.kode_matakuliah, matakuliah.nama_matakuliah, matakuliah.sks, tahun_akademik.tahun_akademik, tahun_akademik.semester')
            ->join('matakuliah', 'matakuliah.id_matakuliah = krs.id_matakuliah')
            ->join('tahun_akademik', 'tahun_akademik.id_thn_akad = krs.id_thn_akad')
            ->where('krs.nim', $nim)
            ->orderBy('tahun_akademik.id_thn_akad', 'ASC')
            ->findAll();
    }

    public static function gradePoint(?string $nilai): float
    {
        return self::GRADE_WEIGHT[strtoupper((string) $nilai)] ?? 0.0;
    }
}
