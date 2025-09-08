<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mesa;

class MesaSeeder extends Seeder
{
    public function run(): void
    {
        $mesas = [
            ['nombre' => 'Mesa 1', 'activa' => true],
            ['nombre' => 'Mesa 2', 'activa' => true],
            ['nombre' => 'Mesa 3', 'activa' => false],
            ['nombre' => 'Mesa 4', 'activa' => true],
        ];

        foreach ($mesas as $mesa) {
            Mesa::create($mesa);
        }
    }
}
