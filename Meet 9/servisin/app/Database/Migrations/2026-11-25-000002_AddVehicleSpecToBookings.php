<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddVehicleSpecToBookings extends Migration
{
    public function up()
    {
        $this->forge->addColumn('bookings', [
            'tipe_kendaraan' => [
                'type'       => 'VARCHAR',
                'constraint' => 40,
                'default'    => 'mpv_sedan',
                'after'      => 'plat_nomor',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('bookings', 'tipe_kendaraan');
    }
}
