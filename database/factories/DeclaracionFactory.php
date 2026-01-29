<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Declaracion>
 */
class DeclaracionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'codigo_seguimiento' => 'DECL-' . date('Y') . '-' . fake()->unique()->numerify('#####'),
            'nombre_contribuyente' => fake()->name(),
            'razon_social' => fake()->company(),
            'direccion_establecimiento' => fake()->address(),
            'nit_dui' => '0614-241287-102-5', // Static valid format for simplicity or use regexify carefully
            'nrc' => fake()->numerify('######-#'),
            'distrito_fiscal' => 'Zacatecoluca',
            'municipio_residencia_fiscal' => fake()->randomElement(['San Rafael Obrajuelo', 'San Juan Nonualco', 'Zacatecoluca']),
            'anio' => date('Y'),
            'monto_activo' => fake()->randomFloat(2, 100, 1000000),
            'correo' => fake()->safeEmail(),
            'archivo_pdf' => 'declaraciones/fake.pdf',
            'estado' => 'Pendiente',
        ];
    }
}
