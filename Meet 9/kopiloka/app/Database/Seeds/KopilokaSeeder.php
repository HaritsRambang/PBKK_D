<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KopilokaSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $this->db->table('users')->insertBatch([
            ['nama' => 'Admin Roastery',    'username' => 'admin',   'no_hp' => '081234510001', 'password' => password_hash('admin123', PASSWORD_DEFAULT),   'role' => 'admin',   'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Dimas Saputra',     'username' => 'pembeli', 'no_hp' => '081234560103', 'password' => password_hash('pembeli123', PASSWORD_DEFAULT), 'role' => 'pembeli', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $this->db->table('kategori')->insertBatch([
            ['nama' => 'Single Origin', 'slug' => 'single-origin', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'House Blend',   'slug' => 'house-blend',   'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Alat Seduh',    'slug' => 'alat-seduh',    'created_at' => $now, 'updated_at' => $now],
        ]);

        $this->db->table('produk')->insertBatch([
            [
                'kategori_id' => 1, 'nama' => 'Aceh Gayo Pantan Musara 250g', 'slug' => 'aceh-gayo-pantan-musara-250g',
                'origin' => 'Takengon, Aceh', 'roast_level' => 'Light', 'berat_gram' => 250,
                'tasting_note' => 'Jeruk Mandarin, Gula Aren, Teh Hitam', 'harga' => 98000, 'stok' => 18,
                'deskripsi' => 'Arabika dataran tinggi 1.600 mdpl dengan proses semi-washed, cocok untuk seduh manual V60 dan Kalita.',
                'foto' => null, 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kategori_id' => 1, 'nama' => 'Bali Kintamani Natural 250g', 'slug' => 'bali-kintamani-natural-250g',
                'origin' => 'Bangli, Bali', 'roast_level' => 'Light', 'berat_gram' => 250,
                'tasting_note' => 'Markisa, Berry Manis, Floral', 'harga' => 105000, 'stok' => 12,
                'deskripsi' => 'Proses natural penuh menghasilkan rasa buah tropis yang cerah dan aftertaste bersih.',
                'foto' => null, 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kategori_id' => 1, 'nama' => 'Toraja Sapan Washed 250g', 'slug' => 'toraja-sapan-washed-250g',
                'origin' => 'Toraja Utara, Sulsel', 'roast_level' => 'Medium', 'berat_gram' => 250,
                'tasting_note' => 'Cokelat Hitam, Rempah Halus, Kacang Panggang', 'harga' => 112000, 'stok' => 9,
                'deskripsi' => 'Kopi berkarakter body penuh dengan keasaman seimbang untuk tubruk maupun espresso.',
                'foto' => null, 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kategori_id' => 2, 'nama' => 'Suroboyo Espresso Blend 500g', 'slug' => 'suroboyo-espresso-blend-500g',
                'origin' => 'Jawa Timur & Flores', 'roast_level' => 'Dark', 'berat_gram' => 500,
                'tasting_note' => 'Karamel, Dark Chocolate, Crema Tebal', 'harga' => 145000, 'stok' => 24,
                'deskripsi' => 'Racikan 70% Arabika dan 30% Robusta pilihan yang diracik khusus untuk kopi susu dan espresso harian.',
                'foto' => null, 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kategori_id' => 3, 'nama' => 'Dripper V60 Keramik Ukuran 02', 'slug' => 'dripper-v60-keramik-02',
                'origin' => 'Peralatan Barista', 'roast_level' => 'Non-Kopi', 'berat_gram' => 420,
                'tasting_note' => 'Kapasitas 1-4 cangkir, retensi panas stabil', 'harga' => 165000, 'stok' => 6,
                'deskripsi' => 'Dripper keramik dengan alur spiral untuk ekstraksi kopi manual yang merata.',
                'foto' => null, 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kategori_id' => 3, 'nama' => 'Ketel Leher Angsa 600ml Matte', 'slug' => 'ketel-leher-angsa-600ml-matte',
                'origin' => 'Peralatan Barista', 'roast_level' => 'Non-Kopi', 'berat_gram' => 550,
                'tasting_note' => 'Stainless steel 304, kontrol tuangan presisi', 'harga' => 215000, 'stok' => 5,
                'deskripsi' => 'Ketel tuang leher angsa berkapasitas 600 ml untuk kontrol debit air seduh manual.',
                'foto' => null, 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
        ]);

        $this->db->table('orders')->insert([
            'invoice'           => 'KL-20261124-0001',
            'user_id'           => 2,
            'nama_penerima'     => 'Dimas Saputra',
            'no_hp'             => '081234560103',
            'alamat_pengiriman' => 'Jl. Mulyosari Utara No. 7, Surabaya',
            'subtotal'          => 203000,
            'ongkir'            => 0,
            'total'             => 203000,
            'status'            => 'selesai',
            'bukti_bayar'       => null,
            'nomor_resi'        => 'JNE8823194021',
            'created_at'        => $now,
            'updated_at'        => $now,
        ]);

        $this->db->table('order_items')->insertBatch([
            ['order_id' => 1, 'produk_id' => 1, 'nama_produk' => 'Aceh Gayo Pantan Musara 250g', 'harga' => 98000,  'qty' => 1, 'subtotal' => 98000],
            ['order_id' => 1, 'produk_id' => 2, 'nama_produk' => 'Bali Kintamani Natural 250g',  'harga' => 105000, 'qty' => 1, 'subtotal' => 105000],
        ]);
    }
}
