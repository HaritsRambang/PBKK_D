<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAccountAuthentication extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'email' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true, 'unique' => true],
            'is_active' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'auth_version' => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('users', ['email', 'is_active', 'auth_version']);
    }
}
