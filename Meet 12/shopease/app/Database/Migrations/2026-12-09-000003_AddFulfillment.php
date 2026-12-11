<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class AddFulfillment extends Migration
{
    public function up()
    {
        $this->forge->modifyColumn('users', ['role' => ['type' => 'ENUM', 'constraint' => ['admin', 'pembeli', 'operator'], 'default' => 'pembeli']]);
        $this->forge->addColumn('orders', [
            'kurir' => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'catatan_pembayaran' => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'verified_by' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'verified_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addField([
            'id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'order_id' => ['type' => 'INT', 'unsigned' => true],
            'actor_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'status_awal' => ['type' => 'VARCHAR', 'constraint' => 30],
            'status_akhir' => ['type' => 'VARCHAR', 'constraint' => 30],
            'catatan' => ['type' => 'VARCHAR', 'constraint' => 500],
            'created_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('order_events');
    }
    public function down()
    {
        $this->forge->dropTable('order_events');
        $this->forge->dropColumn('orders', ['kurir', 'catatan_pembayaran', 'verified_by', 'verified_at']);
        $this->db->table('users')->where('role', 'operator')->delete();
        $this->forge->modifyColumn('users', ['role' => ['type' => 'ENUM', 'constraint' => ['admin', 'pembeli'], 'default' => 'pembeli']]);
    }
}
