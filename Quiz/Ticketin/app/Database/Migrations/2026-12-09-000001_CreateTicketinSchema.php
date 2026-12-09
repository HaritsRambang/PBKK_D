<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTicketinSchema extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'role_name'  => ['type' => 'VARCHAR', 'constraint' => 30, 'unique' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('roles', true);

        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'role_id'    => ['type' => 'INT', 'unsigned' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 190, 'unique' => true],
            'password'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'phone'      => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'status'     => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'active'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('role_id', 'roles', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('users', true);

        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 80],
            'slug'       => ['type' => 'VARCHAR', 'constraint' => 100, 'unique' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('event_categories', true);

        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'organizer_id' => ['type' => 'INT', 'unsigned' => true],
            'category_id'  => ['type' => 'INT', 'unsigned' => true],
            'name'         => ['type' => 'VARCHAR', 'constraint' => 150],
            'slug'         => ['type' => 'VARCHAR', 'constraint' => 180, 'unique' => true],
            'description'  => ['type' => 'TEXT'],
            'event_date'   => ['type' => 'DATE'],
            'start_time'   => ['type' => 'TIME'],
            'end_time'     => ['type' => 'TIME'],
            'venue'        => ['type' => 'VARCHAR', 'constraint' => 150],
            'address'      => ['type' => 'VARCHAR', 'constraint' => 255],
            'status'       => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'published'],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('event_date');
        $this->forge->addKey('status');
        $this->forge->addForeignKey('organizer_id', 'users', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('category_id', 'event_categories', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('events', true);

        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'event_id'      => ['type' => 'INT', 'unsigned' => true],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 80],
            'price'         => ['type' => 'INT', 'unsigned' => true],
            'quota'         => ['type' => 'INT', 'unsigned' => true],
            'reserved_qty'  => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'sold_qty'      => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'max_per_order' => ['type' => 'INT', 'unsigned' => true, 'default' => 5],
            'sale_start'    => ['type' => 'DATETIME', 'null' => true],
            'sale_end'      => ['type' => 'DATETIME', 'null' => true],
            'is_active'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('event_id');
        $this->forge->addForeignKey('event_id', 'events', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('ticket_categories', true);

        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'booking_code'  => ['type' => 'VARCHAR', 'constraint' => 32, 'unique' => true],
            'user_id'       => ['type' => 'INT', 'unsigned' => true],
            'event_id'      => ['type' => 'INT', 'unsigned' => true],
            'attendee_name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'attendee_email'=> ['type' => 'VARCHAR', 'constraint' => 190],
            'subtotal'      => ['type' => 'INT', 'unsigned' => true],
            'admin_fee'     => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'discount'      => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'total_amount'  => ['type' => 'INT', 'unsigned' => true],
            'status'        => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pending'],
            'expired_at'    => ['type' => 'DATETIME'],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('user_id');
        $this->forge->addKey('status');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('event_id', 'events', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('bookings', true);

        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'booking_id'         => ['type' => 'INT', 'unsigned' => true],
            'ticket_category_id' => ['type' => 'INT', 'unsigned' => true],
            'ticket_name'        => ['type' => 'VARCHAR', 'constraint' => 80],
            'quantity'           => ['type' => 'INT', 'unsigned' => true],
            'unit_price'         => ['type' => 'INT', 'unsigned' => true],
            'subtotal'           => ['type' => 'INT', 'unsigned' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('booking_id', 'bookings', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('ticket_category_id', 'ticket_categories', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('booking_items', true);

        $this->forge->addField([
            'id'                => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'booking_id'        => ['type' => 'INT', 'unsigned' => true],
            'payment_reference' => ['type' => 'VARCHAR', 'constraint' => 40, 'unique' => true],
            'payment_method'    => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'manual_transfer'],
            'amount'            => ['type' => 'INT', 'unsigned' => true],
            'payment_status'    => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pending'],
            'customer_note'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'verified_by'       => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'paid_at'           => ['type' => 'DATETIME', 'null' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('booking_id', 'bookings', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('verified_by', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('payments', true);

        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'booking_id'     => ['type' => 'INT', 'unsigned' => true],
            'ticket_code'    => ['type' => 'VARCHAR', 'constraint' => 40, 'unique' => true],
            'qr_token'       => ['type' => 'CHAR', 'constraint' => 64, 'unique' => true],
            'attendee_name'  => ['type' => 'VARCHAR', 'constraint' => 100],
            'attendee_email' => ['type' => 'VARCHAR', 'constraint' => 190],
            'status'         => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'valid'],
            'issued_at'      => ['type' => 'DATETIME'],
            'used_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('booking_id');
        $this->forge->addForeignKey('booking_id', 'bookings', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('e_tickets', true);

        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'e_ticket_id'  => ['type' => 'INT', 'unsigned' => true, 'unique' => true],
            'officer_id'   => ['type' => 'INT', 'unsigned' => true],
            'checkin_time' => ['type' => 'DATETIME'],
            'status'       => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'accepted'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('e_ticket_id', 'e_tickets', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('officer_id', 'users', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('check_ins', true);

        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'event_id'    => ['type' => 'INT', 'unsigned' => true],
            'officer_id'  => ['type' => 'INT', 'unsigned' => true],
            'assigned_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['event_id', 'officer_id'], false, true);
        $this->forge->addForeignKey('event_id', 'events', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('officer_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('event_officers', true);
    }

    public function down()
    {
        foreach (['event_officers', 'check_ins', 'e_tickets', 'payments', 'booking_items', 'bookings', 'ticket_categories', 'events', 'event_categories', 'users', 'roles'] as $table) {
            $this->forge->dropTable($table, true);
        }
    }
}
