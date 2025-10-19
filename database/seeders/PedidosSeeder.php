<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Usuarios;
use App\Models\Pedidos;

class PedidosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Para cada usuario existente crear entre 1 y 5 pedidos
        Usuarios::all()->each(function (Usuarios $usuario) {
            $cantidadPedidos = rand(1, 5);
            Pedidos::factory()->count($cantidadPedidos)->create([
                'user_id' => $usuario->id,
            ]);
        });
    }
}
