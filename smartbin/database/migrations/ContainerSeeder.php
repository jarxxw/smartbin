<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Container;

class ContainerSeeder extends Seeder
{
    public function run(): void
    {
        Container::create([
            'name' => 'Kontainer A',
            'latitude' => -0.2275,
            'longitude' => 100.6325,
            'status' => 'kosong'
        ]);
        Container::create([
            'name' => 'Kontainer B',
            'latitude' => -0.2298,
            'longitude' => 100.6340,
            'status' => 'berisi'
        ]);
        Container::create([
            'name' => 'Kontainer C',
            'latitude' => -0.2312,
            'longitude' => 100.6295,
            'status' => 'hampir_penuh'
        ]);
        Container::create([
            'name' => 'Kontainer D',
            'latitude' => -0.2260,
            'longitude' => 100.6355,
            'status' => 'penuh'
        ]);
    }
}

