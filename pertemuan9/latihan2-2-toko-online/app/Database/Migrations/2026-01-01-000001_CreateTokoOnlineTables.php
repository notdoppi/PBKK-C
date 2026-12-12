<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTokoOnlineTables extends Migration
{
    public function up()
    {
        // 1. users (role_id: 1 = Admin, 2 = Customer)
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama'       => ['type' => 'VARCHAR', 'constraint' => 128],
            'username'   => ['type' => 'VARCHAR', 'constraint' => 64, 'unique' => true],
            'password'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'role_id'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 2],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('users', true);

        // 2. tb_barang
        $this->forge->addField([
            'id_brg'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama_brg'   => ['type' => 'VARCHAR', 'constraint' => 128],
            'keterangan' => ['type' => 'TEXT'],
            'kategori'   => ['type' => 'VARCHAR', 'constraint' => 64],
            'harga'      => ['type' => 'INT', 'constraint' => 11],
            'stok'       => ['type' => 'INT', 'constraint' => 6],
            'gambar'     => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => 'default.svg'],
        ]);
        $this->forge->addKey('id_brg', true);
        $this->forge->createTable('tb_barang', true);

        // 3. tb_invoice
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama'              => ['type' => 'VARCHAR', 'constraint' => 128],
            'alamat'            => ['type' => 'TEXT'],
            'jasa_pengiriman'   => ['type' => 'VARCHAR', 'constraint' => 64, 'default' => 'JNE Reguler'],
            'metode_pembayaran' => ['type' => 'VARCHAR', 'constraint' => 64, 'default' => 'Transfer BCA'],
            'tgl_pesan'         => ['type' => 'DATETIME'],
            'batas_bayar'       => ['type' => 'DATETIME'],
            'status'            => ['type' => 'ENUM', 'constraint' => ['Menunggu Pembayaran', 'Diproses', 'Dikirim', 'Selesai'], 'default' => 'Menunggu Pembayaran'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('tb_invoice', true);

        // 4. tb_pesanan
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'id_invoice' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'id_brg'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'nama_brg'   => ['type' => 'VARCHAR', 'constraint' => 128],
            'jumlah'     => ['type' => 'INT', 'constraint' => 6],
            'harga'      => ['type' => 'INT', 'constraint' => 11],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('id_invoice', 'tb_invoice', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('tb_pesanan', true);
    }

    public function down()
    {
        $this->forge->dropTable('tb_pesanan', true);
        $this->forge->dropTable('tb_invoice', true);
        $this->forge->dropTable('tb_barang', true);
        $this->forge->dropTable('users', true);
    }
}
