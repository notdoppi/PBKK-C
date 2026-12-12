<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SiakadSeeder extends Seeder
{
    public function run()
    {
        // Admin user
        if ($this->db->table('users')->where('username', 'admin')->countAllResults() === 0) {
            $this->db->table('users')->insert([
                'username'   => 'admin',
                'email'      => 'admin@siakad.its.ac.id',
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'full_name'  => 'Administrator SIAKAD',
                'level'      => 'admin',
                'is_active'  => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        // Jurusan
        if ($this->db->table('jurusan')->countAllResults() === 0) {
            $this->db->table('jurusan')->insertBatch([
                ['kode_jurusan' => 'FTEIC', 'nama_jurusan' => 'Fakultas Teknologi Elektro dan Informatika Cerdas'],
                ['kode_jurusan' => 'FTIRS', 'nama_jurusan' => 'Fakultas Teknologi Industri dan Rekayasa Sistem'],
            ]);
        }
        $j1 = $this->db->table('jurusan')->where('kode_jurusan', 'FTEIC')->get()->getRowArray()['id_jurusan'];
        $j2 = $this->db->table('jurusan')->where('kode_jurusan', 'FTIRS')->get()->getRowArray()['id_jurusan'];

        // Prodi
        if ($this->db->table('prodi')->countAllResults() === 0) {
            $this->db->table('prodi')->insertBatch([
                ['kode_prodi' => 'IF', 'nama_prodi' => 'Teknik Informatika', 'id_jurusan' => $j1],
                ['kode_prodi' => 'SI', 'nama_prodi' => 'Sistem Informasi', 'id_jurusan' => $j1],
                ['kode_prodi' => 'TI', 'nama_prodi' => 'Teknik Industri', 'id_jurusan' => $j2],
            ]);
        }
        $pIF = $this->db->table('prodi')->where('kode_prodi', 'IF')->get()->getRowArray()['id_prodi'];
        $pSI = $this->db->table('prodi')->where('kode_prodi', 'SI')->get()->getRowArray()['id_prodi'];

        // Tahun Akademik
        if ($this->db->table('tahun_akademik')->countAllResults() === 0) {
            $this->db->table('tahun_akademik')->insertBatch([
                ['tahun_akademik' => '2025/2026', 'semester' => 'Genap', 'status' => 'Tidak Aktif'],
                ['tahun_akademik' => '2026/2027', 'semester' => 'Ganjil', 'status' => 'Aktif'],
            ]);
        }
        $thnAktif = $this->db->table('tahun_akademik')->where('status', 'Aktif')->get()->getRowArray()['id_thn_akad'];

        // Mata Kuliah
        if ($this->db->table('matakuliah')->countAllResults() === 0) {
            $this->db->table('matakuliah')->insertBatch([
                ['kode_matakuliah' => 'EF234501', 'nama_matakuliah' => 'Pemrograman Berbasis Kerangka Kerja', 'sks' => 3, 'semester' => 5, 'id_prodi' => $pIF],
                ['kode_matakuliah' => 'EF234502', 'nama_matakuliah' => 'Manajemen Proyek Perangkat Lunak', 'sks' => 3, 'semester' => 5, 'id_prodi' => $pIF],
                ['kode_matakuliah' => 'EF234503', 'nama_matakuliah' => 'Pembelajaran Mesin', 'sks' => 3, 'semester' => 5, 'id_prodi' => $pIF],
                ['kode_matakuliah' => 'EF234504', 'nama_matakuliah' => 'Keamanan Informasi', 'sks' => 3, 'semester' => 5, 'id_prodi' => $pIF],
                ['kode_matakuliah' => 'ES234501', 'nama_matakuliah' => 'Enterprise Architecture', 'sks' => 3, 'semester' => 5, 'id_prodi' => $pSI],
            ]);
        }

        // Dosen
        if ($this->db->table('dosen')->countAllResults() === 0) {
            $this->db->table('dosen')->insertBatch([
                [
                    'nidn'          => '0012058001',
                    'nama_dosen'    => 'Fajar Baskoro, S.Kom., M.T.',
                    'alamat'        => 'Keputih, Sukolilo, Surabaya',
                    'jenis_kelamin' => 'Laki-laki',
                    'email'         => 'fajar@if.its.ac.id',
                    'telp'          => '08113001001',
                    'id_prodi'      => $pIF,
                ],
                [
                    'nidn'          => '0024088502',
                    'nama_dosen'    => 'Dr. Ratih Nur Esti, S.Kom., M.Sc.',
                    'alamat'        => 'Mulyosari, Surabaya',
                    'jenis_kelamin' => 'Perempuan',
                    'email'         => 'ratih@if.its.ac.id',
                    'telp'          => '08113001002',
                    'id_prodi'      => $pIF,
                ],
            ]);
        }

        // Mahasiswa
        if ($this->db->table('mahasiswa')->countAllResults() === 0) {
            $this->db->table('mahasiswa')->insertBatch([
                [
                    'nim'           => '5025241198',
                    'nama_lengkap'  => 'Dwinanda Rakhish Baley',
                    'alamat'        => 'Surabaya, Jawa Timur',
                    'email'         => 'dwinanda@student.its.ac.id',
                    'telepon'       => '081234567890',
                    'tempat_lahir'  => 'Surabaya',
                    'tanggal_lahir' => '2006-05-14',
                    'jenis_kelamin' => 'Laki-laki',
                    'id_prodi'      => $pIF,
                ],
                [
                    'nim'           => '5025241101',
                    'nama_lengkap'  => 'Aisyah Putri Ramadhani',
                    'alamat'        => 'Sidoarjo, Jawa Timur',
                    'email'         => 'aisyah@student.its.ac.id',
                    'telepon'       => '081298765432',
                    'tempat_lahir'  => 'Sidoarjo',
                    'tanggal_lahir' => '2006-08-21',
                    'jenis_kelamin' => 'Perempuan',
                    'id_prodi'      => $pIF,
                ],
            ]);
        }

        // Sample KRS & Nilai
        if ($this->db->table('krs')->countAllResults() === 0) {
            $mks = $this->db->table('matakuliah')->where('id_prodi', $pIF)->get()->getResultArray();
            $grades = ['A', 'AB', 'A', 'B'];
            foreach ($mks as $idx => $mk) {
                $this->db->table('krs')->insert([
                    'id_thn_akad'   => $thnAktif,
                    'nim'           => '5025241198',
                    'id_matakuliah' => $mk['id_matakuliah'],
                    'nilai'         => $grades[$idx % count($grades)],
                ]);
            }
        }
    }
}
