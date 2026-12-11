<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDeliveryDates extends Migration
{
    public function up()
    {
        $this->forge->addColumn('orders', [
            'shipped_at' => ['type' => 'DATETIME', 'null' => true],
            'completed_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('orders', ['shipped_at', 'completed_at']);
    }
}
