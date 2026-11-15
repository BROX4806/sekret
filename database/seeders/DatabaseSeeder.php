<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::forceCreate(['name' => 'Sekretaris Umum', 'email' => 'pengurus@sekret.test', 'password' => 'password', 'role' => 'pengurus', 'jabatan' => 'Sekretaris']);
        User::forceCreate(['name' => 'Anggota Contoh', 'email' => 'anggota@sekret.test', 'password' => 'password', 'role' => 'anggota', 'nim' => '2210001']);

        foreach ([['Aula Utama', 120, 'Gedung A Lt. 1'], ['Ruang Rapat B2', 25, 'Gedung B Lt. 2'], ['Ruang Seminar C', 60, 'Gedung C Lt. 3']] as [$n, $k, $l]) {
            Room::create(['nama' => $n, 'kapasitas' => $k, 'lokasi' => $l]);
        }

        foreach ([['INV-001', 'Proyektor', 'Elektronik', 2], ['INV-002', 'Kabel HDMI 10m', 'Elektronik', 4], ['INV-003', 'Kursi Lipat', 'Furnitur', 40], ['INV-004', 'Spidol Whiteboard', 'ATK', 20]] as [$c, $n, $k, $s]) {
            Item::create(['kode' => $c, 'nama' => $n, 'kategori' => $k, 'stok' => $s, 'lokasi' => 'Sekretariat']);
        }
    }
}
