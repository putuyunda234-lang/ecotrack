<?php

namespace Database\Seeders;

use App\Models\JenisSampah;
use Illuminate\Database\Seeder;

class JenisSampahSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_sampah' => 'Plastik', 'poin_per_kg' => 100],
            ['nama_sampah' => 'Kertas', 'poin_per_kg' => 80],
            ['nama_sampah' => 'Kaca', 'poin_per_kg' => 120],
            ['nama_sampah' => 'Logam', 'poin_per_kg' => 150],
            ['nama_sampah' => 'Organik', 'poin_per_kg' => 50],
        ];

        foreach ($data as $item) {
            JenisSampah::create($item);
        }
    }
}
