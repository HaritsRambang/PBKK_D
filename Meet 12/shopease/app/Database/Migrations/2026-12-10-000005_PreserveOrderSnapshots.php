<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class PreserveOrderSnapshots extends Migration
{
    public function up()
    {
        foreach ([['produk', 'kategori_id', 'kategori', 'RESTRICT'], ['order_items', 'produk_id', 'produk', 'SET NULL']] as [$table, $column, $target, $delete]) {
            foreach ($this->db->getForeignKeyData($table) as $foreign) {
                if (in_array($column, $foreign->column_name, true)) $this->forge->dropForeignKey($table, $foreign->constraint_name);
            }
            $this->forge->addForeignKey($column, $target, 'id', 'CASCADE', $delete);
            $this->forge->processIndexes($table);
        }
    }
    public function down()
    {
        // Kebijakan perlindungan snapshot tetap dipertahankan ketika rollback.
    }
}
