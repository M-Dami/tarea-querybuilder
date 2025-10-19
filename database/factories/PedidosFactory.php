<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Pedidos;
use App\Models\Usuarios;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pedidos>
 */
class PedidosFactory extends Factory
{
    // modelo a utilzar.
    protected $model = Pedidos::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'producto' => $this->faker->words(asText: true, nb: 3),
            'cantidad' => $this->faker->numberBetween(1, 10),
            'total' => function (array $attributes) {
                // total = precio aleatorio * cantidad
                $precio = $this->faker->randomFloat(2, 5, 200);
                return $precio * ($attributes['cantidad'] ?? 1);
            },
            // relacionar con Usuarios: usar factory para crear si no existe
            'user_id' => Usuarios::factory(),
        ];
    }
}
