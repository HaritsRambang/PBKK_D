<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TicketinSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        foreach (['admin', 'organizer', 'officer', 'customer'] as $role) {
            $this->db->table('roles')->insert(['role_name' => $role, 'created_at' => $now, 'updated_at' => $now]);
        }

        $roles = array_column($this->db->table('roles')->get()->getResultArray(), 'id', 'role_name');
        $accounts = [
            ['name' => 'TIKETIN Admin', 'email' => 'admin@tiketin.test', 'role' => 'admin'],
            ['name' => 'Ruang Kreasi', 'email' => 'organizer@tiketin.test', 'role' => 'organizer'],
            ['name' => 'Pintu Masuk', 'email' => 'officer@tiketin.test', 'role' => 'officer'],
            ['name' => 'Pengunjung Demo', 'email' => 'customer@tiketin.test', 'role' => 'customer'],
        ];
        foreach ($accounts as $account) {
            $this->db->table('users')->insert([
                'role_id'    => $roles[$account['role']],
                'name'       => $account['name'],
                'email'      => $account['email'],
                'password'   => password_hash('Tiketin123!', PASSWORD_DEFAULT),
                'status'     => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        foreach ([
            ['name' => 'Musik & Pertunjukan', 'slug' => 'musik-pertunjukan'],
            ['name' => 'Belajar & Berkarya', 'slug' => 'belajar-berkarya'],
            ['name' => 'Komunitas', 'slug' => 'komunitas'],
        ] as $category) {
            $this->db->table('event_categories')->insert($category + ['created_at' => $now, 'updated_at' => $now]);
        }

        $organizerId = $this->db->table('users')->where('email', 'organizer@tiketin.test')->get()->getRow()->id;
        $officerId = $this->db->table('users')->where('email', 'officer@tiketin.test')->get()->getRow()->id;
        $categories = array_column($this->db->table('event_categories')->get()->getResultArray(), 'id', 'slug');
        $events = [
            [
                'name'        => 'Malam di Taman Kota',
                'slug'        => 'malam-di-taman-kota',
                'category_id' => $categories['musik-pertunjukan'],
                'description' => 'Satu malam berisi musik akustik, karya lokal, dan suasana taman yang hangat.',
                'event_date'  => date('Y-m-d', strtotime('+14 days')),
                'start_time'  => '18:30:00',
                'end_time'    => '22:00:00',
                'venue'       => 'Taman Ismail Marzuki',
                'address'     => 'Jl. Cikini Raya, Jakarta Pusat',
            ],
            [
                'name'        => 'Ruang Reka: Workshop Poster',
                'slug'        => 'ruang-reka-workshop-poster',
                'category_id' => $categories['belajar-berkarya'],
                'description' => 'Workshop poster untuk pemula: dari ide, komposisi, sampai karya siap dibawa pulang.',
                'event_date'  => date('Y-m-d', strtotime('+21 days')),
                'start_time'  => '10:00:00',
                'end_time'    => '15:00:00',
                'venue'       => 'M Bloc Space',
                'address'     => 'Jl. Panglima Polim, Jakarta Selatan',
            ],
        ];

        foreach ($events as $event) {
            $this->db->table('events')->insert($event + [
                'organizer_id' => $organizerId,
                'status'       => 'published',
                'created_at'   => $now,
                'updated_at'   => $now,
            ]);
            $eventId = $this->db->insertID();
            $this->db->table('ticket_categories')->insert([
                'event_id'      => $eventId,
                'name'          => 'Akses Umum',
                'price'         => 85000,
                'quota'         => 120,
                'max_per_order' => 4,
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);
            $this->db->table('event_officers')->insert([
                'event_id'    => $eventId,
                'officer_id'  => $officerId,
                'assigned_at' => $now,
            ]);
        }
    }
}
