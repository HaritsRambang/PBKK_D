<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateServisinTables extends Migration
{
    public function up()
    {
        // Tabel users
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nama'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'username'   => ['type' => 'VARCHAR', 'constraint' => 50, 'unique' => true],
            'no_hp'      => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'password'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'role'       => ['type' => 'ENUM', 'constraint' => ['admin', 'pelanggan'], 'default' => 'pelanggan'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('users', true);

        // Tabel layanan
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nama_layanan' => ['type' => 'VARCHAR', 'constraint' => 120],
            'slug'         => ['type' => 'VARCHAR', 'constraint' => 140, 'unique' => true],
            'kategori'     => ['type' => 'ENUM', 'constraint' => ['Berkala', 'Mesin', 'Kaki-kaki', 'Kelistrikan']],
            'harga'        => ['type' => 'INT', 'unsigned' => true],
            'estimasi_jam' => ['type' => 'DECIMAL', 'constraint' => '4,1', 'default' => 1.0],
            'deskripsi'    => ['type' => 'TEXT'],
            'foto'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_aktif'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('layanan', true);

        // Tabel bookings
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'kode_booking'      => ['type' => 'VARCHAR', 'constraint' => 30, 'unique' => true],
            'user_id'           => ['type' => 'INT', 'unsigned' => true],
            'layanan_id'        => ['type' => 'INT', 'unsigned' => true],
            'plat_nomor'        => ['type' => 'VARCHAR', 'constraint' => 20],
            'merk_kendaraan'    => ['type' => 'VARCHAR', 'constraint' => 80],
            'tanggal_servis'    => ['type' => 'DATE'],
            'jam_servis'        => ['type' => 'VARCHAR', 'constraint' => 10],
            'keluhan'           => ['type' => 'TEXT', 'null' => true],
            'total_biaya'       => ['type' => 'INT', 'unsigned' => true],
            'status_servis'     => ['type' => 'ENUM', 'constraint' => ['menunggu', 'dikerjakan', 'selesai', 'dibatalkan'], 'default' => 'menunggu'],
            'status_bayar'      => ['type' => 'ENUM', 'constraint' => ['belum_bayar', 'menunggu_verifikasi', 'lunas'], 'default' => 'belum_bayar'],
            'bukti_bayar'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'nama_mekanik'      => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'catatan_mekanik'   => ['type' => 'TEXT', 'null' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('layanan_id', 'layanan', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('bookings', true);
    }

    public function down()
    {
        $this->forge->dropTable('bookings', true);
        $this->forge->dropTable('layanan', true);
        $this->forge->dropTable('users', true);
    }
}
