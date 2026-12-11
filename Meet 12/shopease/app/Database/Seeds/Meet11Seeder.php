<?php
namespace App\Database\Seeds;
use CodeIgniter\Database\Seeder;

class Meet11Seeder extends Seeder
{
    public function run()
    {
        if ($this->db->table('users')->countAllResults() > 0) throw new \RuntimeException('Gunakan database kosong untuk data demo.');
        $now = date('Y-m-d H:i:s');
        foreach ([['admin','admin123','Admin ShopEase','admin'], ['pembeli','pembeli123','Dimas Saputra','pembeli'], ['operator','operator123','Nara Pengemasan','operator'], ['rani','rani123','Rani Pramesti','pembeli']] as $u) {
            $this->db->table('users')->insert(['username'=>$u[0], 'email'=>$u[0] . '@shopease.test', 'password'=>password_hash($u[1], PASSWORD_DEFAULT), 'nama'=>$u[2], 'role'=>$u[3], 'no_hp'=>'081234567890', 'created_at'=>$now,'updated_at'=>$now]);
        }
        foreach ([['Alat Tulis','alat-tulis'],['Aksesori Digital','aksesori-digital'],['Meja & Ruang','meja-ruang'],['Gaya Harian','gaya-harian']] as $k) {
            $this->db->table('kategori')->insert(['nama'=>$k[0],'slug'=>$k[1],'created_at'=>$now,'updated_at'=>$now]);
        }
        $products = [
            [1,'Notebook Grid A5','notebook-grid-a5','Paperlane','ATK',320,42000,30,'96 halaman, kertas 100 gsm','notebook.svg'],
            [1,'Pena Gel Set 5 Warna','pena-gel-set-5-warna','Tinta','ATK',90,28000,45,'Ujung 0,5 mm, tinta cepat kering','pen.svg'],
            [3,'Desk Organizer Modular','desk-organizer-modular','Ruang','Perlengkapan',550,89000,18,'Tiga kompartemen, bahan ABS','organizer.svg'],
            [2,'Keyboard Wireless Compact','keyboard-wireless-compact','Keyspace','Elektronik',650,249000,12,'Layout 75%, koneksi Bluetooth','keyboard.svg'],
            [3,'Lampu Meja Focus LED','lampu-meja-focus-led','Luma','Elektronik',800,179000,16,'Tiga suhu cahaya, daya USB-C','lamp.svg'],
            [2,'Mouse Silent Wireless','mouse-silent-wireless','Keyspace','Aksesori',110,119000,22,'Klik senyap, receiver 2,4 GHz','mouse.svg'],
            [4,'Botol Minum Steel 600 ml','botol-minum-steel-600ml','Daywell','Perlengkapan',360,139000,20,'Dinding ganda, tutup anti bocor','bottle.svg'],
            [4,'Tote Bag Canvas Daily','tote-bag-canvas-daily','Daywell','Perlengkapan',250,69000,25,'Kanvas 12 oz, kantong dalam','tote.svg'],
            [2,'Desk Mat Felt 80 cm','desk-mat-felt-80cm','Ruang','Aksesori',400,79000,4,'Alas anti selip, tepi jahit','mat.svg'],
            [1,'Sticky Notes Pastel Pack','sticky-notes-pastel-pack','Paperlane','ATK',100,19000,50,'Lima warna, 100 lembar per pad','notes.svg'],
            [2,'Stand Laptop Aluminium','stand-laptop-aluminium','Ruang','Aksesori',900,229000,7,'Sudut lipat, laptop hingga 16 inci','stand.svg'],
            [1,'Planner Mingguan A4','planner-mingguan-a4','Paperlane','ATK',300,55000,0,'52 lembar tanpa tanggal','planner.svg'],
        ];
        foreach ($products as $p) {
            $this->db->table('produk')->insert(['kategori_id'=>$p[0], 'nama'=>$p[1], 'slug'=>$p[2], 'merek'=>$p[3], 'jenis_produk'=>$p[4], 'berat_gram'=>$p[5], 'harga'=>$p[6], 'stok'=>$p[7], 'spesifikasi'=>$p[8], 'foto'=>$p[9], 'deskripsi'=>$p[1] . ' dirancang untuk menemani kegiatan belajar dan bekerja. ' . $p[8] . '. Pilih varian yang tersedia sebelum checkout.', 'is_aktif'=>1, 'created_at'=>$now,'updated_at'=>$now]);
        }
        $this->db->table('produk')->insert(['kategori_id'=>2,'nama'=>'Hub USB Generasi Lama','slug'=>'hub-usb-generasi-lama','merek'=>'Keyspace','jenis_produk'=>'Elektronik','berat_gram'=>150,'harga'=>99000,'stok'=>3,'spesifikasi'=>'Arsip katalog','deskripsi'=>'Produk arsip untuk pengujian penyembunyian produk nonaktif.','foto'=>'stand.svg','is_aktif'=>0,'created_at'=>$now,'updated_at'=>$now]);
        $this->db->table('addresses')->insert(['user_id'=>2,'nama_penerima'=>'Dimas Saputra','no_hp'=>'081234567890','alamat_pengiriman'=>'Jl. Sukolilo Indah No. 10, Surabaya']);
        $this->db->table('orders')->insert(['invoice'=>'SE-DEMO-0001','user_id'=>2,'nama_penerima'=>'Dimas Saputra','no_hp'=>'081234567890','alamat_pengiriman'=>'Jl. Sukolilo Indah No. 10, Surabaya','subtotal'=>84000,'ongkir'=>18000,'total'=>102000,'status'=>'selesai','kurir'=>'JNE','nomor_resi'=>'DEMO1001','created_at'=>$now,'updated_at'=>$now]);
        $this->db->table('order_items')->insert(['order_id'=>1,'produk_id'=>1,'nama_produk'=>'Notebook Grid A5','varian'=>'Biru','harga'=>42000,'qty'=>2,'subtotal'=>84000]);
        $this->db->table('reviews')->insert(['user_id'=>2,'produk_id'=>1,'rating'=>5,'komentar'=>'Kertas nyaman untuk catatan kuliah dan sketsa alur aplikasi.','created_at'=>$now]);
        $this->db->table('order_events')->insert(['order_id'=>1,'actor_id'=>1,'status_awal'=>'dikirim','status_akhir'=>'selesai','catatan'=>'Transaksi demonstrasi dari seeder.','created_at'=>$now]);
    }
}
