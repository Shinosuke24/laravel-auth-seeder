<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Buku; // pakai model Buku

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // generate 20 data buku dummy
        for ($i = 0; $i < 20; $i++) {
            Buku::create([
                'judul' => fake()->sentence(3),   // contoh: "Belajar Laravel Dasar"
                'penulis' => fake()->name(),      // contoh: "Budi Santoso"
                'harga' => rand(10000, 100000),   // harga random 10rb - 100rb
                'tgl_terbit' => fake()->date(),   // tanggal acak
            ]);
        }
    }
}
