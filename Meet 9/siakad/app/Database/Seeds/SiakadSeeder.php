<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SiakadSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $this->db->table('prodi')->insertBatch([
            ['kode' => 'IF', 'nama' => 'Teknik Informatika', 'fakultas' => 'FTEIC', 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 'SI', 'nama' => 'Sistem Informasi',   'fakultas' => 'FTEIC', 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 'TK', 'nama' => 'Teknik Komputer',    'fakultas' => 'FTEIC', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $this->db->table('users')->insertBatch([
            ['nama' => 'Admin Akademik',         'username' => 'admin',      'password' => password_hash('admin123', PASSWORD_DEFAULT),   'role' => 'admin',     'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Dr. Hendra Kusuma',      'username' => 'dosen1',     'password' => password_hash('dosen123', PASSWORD_DEFAULT),   'role' => 'dosen',     'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Ir. Ratna Dewi, M.T.',   'username' => 'dosen2',     'password' => password_hash('dosen123', PASSWORD_DEFAULT),   'role' => 'dosen',     'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Raka Pratama Wijaya',    'username' => '5025231011', 'password' => password_hash('5025231011', PASSWORD_DEFAULT), 'role' => 'mahasiswa', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Nadia Kusuma Putri',     'username' => '5026231024', 'password' => password_hash('5026231024', PASSWORD_DEFAULT), 'role' => 'mahasiswa', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Fajar Nugroho',          'username' => '5025231067', 'password' => password_hash('5025231067', PASSWORD_DEFAULT), 'role' => 'mahasiswa', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $this->db->table('dosen')->insertBatch([
            ['user_id' => 2, 'prodi_id' => 1, 'nidn' => '0014057801', 'nama' => 'Dr. Hendra Kusuma',    'keahlian' => 'Rekayasa Perangkat Lunak', 'created_at' => $now, 'updated_at' => $now],
            ['user_id' => 3, 'prodi_id' => 2, 'nidn' => '0022098102', 'nama' => 'Ir. Ratna Dewi, M.T.', 'keahlian' => 'Basis Data & Enterprise',  'created_at' => $now, 'updated_at' => $now],
        ]);

        $this->db->table('mahasiswa')->insertBatch([
            ['user_id' => 4, 'prodi_id' => 1, 'dosen_wali_id' => 1, 'nim' => '5025231011', 'nama' => 'Raka Pratama Wijaya', 'angkatan' => 2023, 'alamat' => 'Jl. Keputih Tegal No. 18, Surabaya',  'created_at' => $now, 'updated_at' => $now],
            ['user_id' => 5, 'prodi_id' => 2, 'dosen_wali_id' => 2, 'nim' => '5026231024', 'nama' => 'Nadia Kusuma Putri',  'angkatan' => 2023, 'alamat' => 'Jl. Gebang Lor No. 42, Surabaya',     'created_at' => $now, 'updated_at' => $now],
            ['user_id' => 6, 'prodi_id' => 1, 'dosen_wali_id' => 1, 'nim' => '5025231067', 'nama' => 'Fajar Nugroho',       'angkatan' => 2023, 'alamat' => 'Jl. Klampis Semolo No. 25, Surabaya', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $this->db->table('matakuliah')->insertBatch([
            ['prodi_id' => 1, 'dosen_id' => 1, 'kode' => 'IF301', 'nama' => 'Pemrograman Berbasis Kerangka Kerja', 'sks' => 3, 'semester' => 5, 'kuota' => 35, 'jadwal' => 'Senin 08:00 - 10:30 (IF-105)',  'created_at' => $now, 'updated_at' => $now],
            ['prodi_id' => 1, 'dosen_id' => 1, 'kode' => 'IF304', 'nama' => 'Arsitektur Perangkat Lunak',          'sks' => 3, 'semester' => 5, 'kuota' => 30, 'jadwal' => 'Selasa 10:00 - 12:30 (IF-102)', 'created_at' => $now, 'updated_at' => $now],
            ['prodi_id' => 1, 'dosen_id' => 2, 'kode' => 'IF308', 'nama' => 'Manajemen Basis Data Lanjut',         'sks' => 4, 'semester' => 5, 'kuota' => 30, 'jadwal' => 'Rabu 13:00 - 16:00 (LP-201)',   'created_at' => $now, 'updated_at' => $now],
            ['prodi_id' => 2, 'dosen_id' => 2, 'kode' => 'SI302', 'nama' => 'Sistem Informasi Enterprise',         'sks' => 3, 'semester' => 5, 'kuota' => 35, 'jadwal' => 'Kamis 08:00 - 10:30 (SI-204)',  'created_at' => $now, 'updated_at' => $now],
            ['prodi_id' => 1, 'dosen_id' => 1, 'kode' => 'IF202', 'nama' => 'Struktur Data & Algoritma',           'sks' => 4, 'semester' => 3, 'kuota' => 40, 'jadwal' => 'Jumat 08:00 - 11:00 (IF-101)',  'created_at' => $now, 'updated_at' => $now],
        ]);

        $this->db->table('krs')->insertBatch([
            // Riwayat semester lalu (sudah dinilai)
            ['mahasiswa_id' => 1, 'matakuliah_id' => 5, 'periode' => '2025/2026 Genap', 'nilai_angka' => 88.00, 'nilai_huruf' => 'A',  'bobot' => 4.00, 'created_at' => $now, 'updated_at' => $now],
            ['mahasiswa_id' => 1, 'matakuliah_id' => 3, 'periode' => '2025/2026 Genap', 'nilai_angka' => 80.00, 'nilai_huruf' => 'AB', 'bobot' => 3.50, 'created_at' => $now, 'updated_at' => $now],
            // Periode aktif
            ['mahasiswa_id' => 1, 'matakuliah_id' => 1, 'periode' => '2026/2027 Gasal', 'nilai_angka' => 90.00, 'nilai_huruf' => 'A',  'bobot' => 4.00, 'created_at' => $now, 'updated_at' => $now],
            ['mahasiswa_id' => 1, 'matakuliah_id' => 2, 'periode' => '2026/2027 Gasal', 'nilai_angka' => null,  'nilai_huruf' => null, 'bobot' => null, 'created_at' => $now, 'updated_at' => $now],
            ['mahasiswa_id' => 2, 'matakuliah_id' => 4, 'periode' => '2026/2027 Gasal', 'nilai_angka' => 84.00, 'nilai_huruf' => 'AB', 'bobot' => 3.50, 'created_at' => $now, 'updated_at' => $now],
            ['mahasiswa_id' => 3, 'matakuliah_id' => 1, 'periode' => '2026/2027 Gasal', 'nilai_angka' => 78.00, 'nilai_huruf' => 'AB', 'bobot' => 3.50, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
