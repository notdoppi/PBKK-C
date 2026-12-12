<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSiakadTables extends Migration
{
    public function up()
    {
        // 1. users
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'username'   => ['type' => 'VARCHAR', 'constraint' => 64, 'unique' => true],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 128, 'unique' => true],
            'password'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'full_name'  => ['type' => 'VARCHAR', 'constraint' => 128],
            'level'      => ['type' => 'ENUM', 'constraint' => ['admin', 'mahasiswa'], 'default' => 'admin'],
            'is_active'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('users', true);

        // 2. jurusan
        $this->forge->addField([
            'id_jurusan'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kode_jurusan' => ['type' => 'VARCHAR', 'constraint' => 16, 'unique' => true],
            'nama_jurusan' => ['type' => 'VARCHAR', 'constraint' => 128],
        ]);
        $this->forge->addKey('id_jurusan', true);
        $this->forge->createTable('jurusan', true);

        // 3. prodi
        $this->forge->addField([
            'id_prodi'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kode_prodi' => ['type' => 'VARCHAR', 'constraint' => 16, 'unique' => true],
            'nama_prodi' => ['type' => 'VARCHAR', 'constraint' => 128],
            'id_jurusan' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
        ]);
        $this->forge->addKey('id_prodi', true);
        $this->forge->addForeignKey('id_jurusan', 'jurusan', 'id_jurusan', 'CASCADE', 'CASCADE');
        $this->forge->createTable('prodi', true);

        // 4. tahun_akademik
        $this->forge->addField([
            'id_thn_akad'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'tahun_akademik' => ['type' => 'VARCHAR', 'constraint' => 20],
            'semester'       => ['type' => 'ENUM', 'constraint' => ['Ganjil', 'Genap']],
            'status'         => ['type' => 'ENUM', 'constraint' => ['Aktif', 'Tidak Aktif'], 'default' => 'Tidak Aktif'],
        ]);
        $this->forge->addKey('id_thn_akad', true);
        $this->forge->createTable('tahun_akademik', true);

        // 5. matakuliah
        $this->forge->addField([
            'id_matakuliah'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kode_matakuliah' => ['type' => 'VARCHAR', 'constraint' => 20, 'unique' => true],
            'nama_matakuliah' => ['type' => 'VARCHAR', 'constraint' => 128],
            'sks'             => ['type' => 'TINYINT', 'constraint' => 2],
            'semester'        => ['type' => 'TINYINT', 'constraint' => 2],
            'id_prodi'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
        ]);
        $this->forge->addKey('id_matakuliah', true);
        $this->forge->addForeignKey('id_prodi', 'prodi', 'id_prodi', 'CASCADE', 'CASCADE');
        $this->forge->createTable('matakuliah', true);

        // 6. dosen
        $this->forge->addField([
            'id_dosen'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nidn'          => ['type' => 'VARCHAR', 'constraint' => 30, 'unique' => true],
            'nama_dosen'    => ['type' => 'VARCHAR', 'constraint' => 128],
            'alamat'        => ['type' => 'TEXT', 'null' => true],
            'jenis_kelamin' => ['type' => 'ENUM', 'constraint' => ['Laki-laki', 'Perempuan']],
            'email'         => ['type' => 'VARCHAR', 'constraint' => 128],
            'telp'          => ['type' => 'VARCHAR', 'constraint' => 25, 'null' => true],
            'id_prodi'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
        ]);
        $this->forge->addKey('id_dosen', true);
        $this->forge->addForeignKey('id_prodi', 'prodi', 'id_prodi', 'CASCADE', 'CASCADE');
        $this->forge->createTable('dosen', true);

        // 7. mahasiswa
        $this->forge->addField([
            'id_mahasiswa'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nim'           => ['type' => 'VARCHAR', 'constraint' => 25, 'unique' => true],
            'nama_lengkap'  => ['type' => 'VARCHAR', 'constraint' => 128],
            'alamat'        => ['type' => 'TEXT', 'null' => true],
            'email'         => ['type' => 'VARCHAR', 'constraint' => 128],
            'telepon'       => ['type' => 'VARCHAR', 'constraint' => 25, 'null' => true],
            'tempat_lahir'  => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true],
            'tanggal_lahir' => ['type' => 'DATE', 'null' => true],
            'jenis_kelamin' => ['type' => 'ENUM', 'constraint' => ['Laki-laki', 'Perempuan']],
            'id_prodi'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
        ]);
        $this->forge->addKey('id_mahasiswa', true);
        $this->forge->addForeignKey('id_prodi', 'prodi', 'id_prodi', 'CASCADE', 'CASCADE');
        $this->forge->createTable('mahasiswa', true);

        // 8. krs
        $this->forge->addField([
            'id_krs'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'id_thn_akad'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'nim'           => ['type' => 'VARCHAR', 'constraint' => 25],
            'id_matakuliah' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'nilai'         => ['type' => 'VARCHAR', 'constraint' => 3, 'null' => true],
        ]);
        $this->forge->addKey('id_krs', true);
        $this->forge->addForeignKey('id_thn_akad', 'tahun_akademik', 'id_thn_akad', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_matakuliah', 'matakuliah', 'id_matakuliah', 'CASCADE', 'CASCADE');
        $this->forge->createTable('krs', true);
    }

    public function down()
    {
        $this->forge->dropTable('krs', true);
        $this->forge->dropTable('mahasiswa', true);
        $this->forge->dropTable('dosen', true);
        $this->forge->dropTable('matakuliah', true);
        $this->forge->dropTable('tahun_akademik', true);
        $this->forge->dropTable('prodi', true);
        $this->forge->dropTable('jurusan', true);
        $this->forge->dropTable('users', true);
    }
}
