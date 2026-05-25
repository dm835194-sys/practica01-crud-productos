<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Producto::create([
            'nombre' => 'Router MikroTik hEX',
            'descripcion' => 'Router Gigabit Ethernet de 5 puertos ideal para administración de red.',
            'precio' => 1250.00,
            'stock' => 15
        ]);

        Producto::create([
            'nombre' => 'Antena Ubiquiti LiteBeam M5',
            'descripcion' => 'CPE airMAX de 5 GHz con antena direccional.',
            'precio' => 1100.50,
            'stock' => 8
        ]);

        Producto::create([
            'nombre' => 'Switch Cisco Catalyst 2960',
            'descripcion' => 'Switch administrable de 24 puertos para infraestructura.',
            'precio' => 4500.00,
            'stock' => 5
        ]);
    }
}