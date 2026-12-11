<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateShopEaseTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nama'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'username'   => ['type' => 'VARCHAR', 'constraint' => 50, 'unique' => true],
            'no_hp'      => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'password'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'role'       => ['type' => 'ENUM', 'constraint' => ['admin', 'pembeli'], 'default' => 'pembeli'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('users', true);

        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nama'       => ['type' => 'VARCHAR', 'constraint' => 80],
            'slug'       => ['type' => 'VARCHAR', 'constraint' => 100, 'unique' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('kategori', true);

        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'kategori_id'  => ['type' => 'INT', 'unsigned' => true],
            'nama'         => ['type' => 'VARCHAR', 'constraint' => 140],
            'slug'         => ['type' => 'VARCHAR', 'constraint' => 160, 'unique' => true],
            'merek'       => ['type' => 'VARCHAR', 'constraint' => 80],
            'jenis_produk'  => ['type' => 'ENUM', 'constraint' => ['ATK', 'Aksesori', 'Elektronik', 'Perlengkapan'], 'default' => 'Aksesori'],
            'berat_gram'   => ['type' => 'INT', 'unsigned' => true, 'default' => 250],
            'spesifikasi' => ['type' => 'VARCHAR', 'constraint' => 180],
            'harga'        => ['type' => 'INT', 'unsigned' => true],
            'stok'         => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'deskripsi'    => ['type' => 'TEXT'],
            'foto'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_aktif'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('kategori_id', 'kategori', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('produk', true);

        $this->forge->addField([
            'id'                => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'invoice'           => ['type' => 'VARCHAR', 'constraint' => 30, 'unique' => true],
            'user_id'           => ['type' => 'INT', 'unsigned' => true],
            'nama_penerima'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'no_hp'             => ['type' => 'VARCHAR', 'constraint' => 20],
            'alamat_pengiriman' => ['type' => 'TEXT'],
            'subtotal'          => ['type' => 'INT', 'unsigned' => true],
            'ongkir'            => ['type' => 'INT', 'unsigned' => true],
            'total'             => ['type' => 'INT', 'unsigned' => true],
            'status'            => ['type' => 'ENUM', 'constraint' => ['menunggu_pembayaran', 'menunggu_verifikasi', 'diproses', 'dikirim', 'selesai', 'dibatalkan'], 'default' => 'menunggu_pembayaran'],
            'bukti_bayar'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'nomor_resi'        => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('orders', true);

        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'order_id'    => ['type' => 'INT', 'unsigned' => true],
            'produk_id'   => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'nama_produk' => ['type' => 'VARCHAR', 'constraint' => 140],
            'harga'       => ['type' => 'INT', 'unsigned' => true],
            'qty'         => ['type' => 'INT', 'unsigned' => true],
            'subtotal'    => ['type' => 'INT', 'unsigned' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('produk_id', 'produk', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('order_items', true);
    }

    public function down()
    {
        $this->forge->dropTable('order_items', true);
        $this->forge->dropTable('orders', true);
        $this->forge->dropTable('produk', true);
        $this->forge->dropTable('kategori', true);
        $this->forge->dropTable('users', true);
    }
}
