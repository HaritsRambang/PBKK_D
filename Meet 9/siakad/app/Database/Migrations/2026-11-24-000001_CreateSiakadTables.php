<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSiakadTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nama'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'username'   => ['type' => 'VARCHAR', 'constraint' => 50, 'unique' => true],
            'password'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'role'       => ['type' => 'ENUM', 'constraint' => ['admin', 'dosen', 'mahasiswa']],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('users', true);

        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'kode'       => ['type' => 'VARCHAR', 'constraint' => 10, 'unique' => true],
            'nama'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'fakultas'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('prodi', true);

        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'    => ['type' => 'INT', 'unsigned' => true],
            'prodi_id'   => ['type' => 'INT', 'unsigned' => true],
            'nidn'       => ['type' => 'VARCHAR', 'constraint' => 20, 'unique' => true],
            'nama'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'keahlian'   => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('prodi_id', 'prodi', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('dosen', true);

        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'       => ['type' => 'INT', 'unsigned' => true],
            'prodi_id'      => ['type' => 'INT', 'unsigned' => true],
            'dosen_wali_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'nim'           => ['type' => 'VARCHAR', 'constraint' => 20, 'unique' => true],
            'nama'          => ['type' => 'VARCHAR', 'constraint' => 100],
            'angkatan'      => ['type' => 'INT', 'constraint' => 4],
            'alamat'        => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('prodi_id', 'prodi', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('dosen_wali_id', 'dosen', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('mahasiswa', true);

        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'prodi_id'   => ['type' => 'INT', 'unsigned' => true],
            'dosen_id'   => ['type' => 'INT', 'unsigned' => true],
            'kode'       => ['type' => 'VARCHAR', 'constraint' => 15, 'unique' => true],
            'nama'       => ['type' => 'VARCHAR', 'constraint' => 120],
            'sks'        => ['type' => 'TINYINT', 'unsigned' => true],
            'semester'   => ['type' => 'TINYINT', 'unsigned' => true],
            'kuota'      => ['type' => 'INT', 'unsigned' => true, 'default' => 40],
            'jadwal'     => ['type' => 'VARCHAR', 'constraint' => 80],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('prodi_id', 'prodi', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('dosen_id', 'dosen', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('matakuliah', true);

        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'mahasiswa_id'  => ['type' => 'INT', 'unsigned' => true],
            'matakuliah_id' => ['type' => 'INT', 'unsigned' => true],
            'periode'       => ['type' => 'VARCHAR', 'constraint' => 30],
            'nilai_angka'   => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'nilai_huruf'   => ['type' => 'VARCHAR', 'constraint' => 3, 'null' => true],
            'bobot'         => ['type' => 'DECIMAL', 'constraint' => '3,2', 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('mahasiswa_id', 'mahasiswa', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('matakuliah_id', 'matakuliah', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('krs', true);
    }

    public function down()
    {
        $this->forge->dropTable('krs', true);
        $this->forge->dropTable('matakuliah', true);
        $this->forge->dropTable('mahasiswa', true);
        $this->forge->dropTable('dosen', true);
        $this->forge->dropTable('prodi', true);
        $this->forge->dropTable('users', true);
    }
}
