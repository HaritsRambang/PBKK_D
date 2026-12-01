<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddReviewsFavoritesAndGrind extends Migration
{
    public function up()
    {
        $this->forge->addColumn('order_items', [
            'grind_size' => [
                'type'       => 'VARCHAR',
                'constraint' => 40,
                'default'    => 'Biji Utuh',
                'after'      => 'nama_produk',
            ],
        ]);

        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'    => ['type' => 'INT', 'unsigned' => true],
            'produk_id'  => ['type' => 'INT', 'unsigned' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['user_id', 'produk_id']);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('produk_id', 'produk', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('favorites', true);

        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'    => ['type' => 'INT', 'unsigned' => true],
            'produk_id'  => ['type' => 'INT', 'unsigned' => true],
            'rating'     => ['type' => 'TINYINT', 'unsigned' => true],
            'komentar'   => ['type' => 'TEXT'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('produk_id', 'produk', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('reviews', true);
    }

    public function down()
    {
        $this->forge->dropTable('reviews', true);
        $this->forge->dropTable('favorites', true);
        $this->forge->dropColumn('order_items', 'grind_size');
    }
}
