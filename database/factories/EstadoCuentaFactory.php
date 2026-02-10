<?php

namespace Database\Factories;

use App\Models\EstadoCuenta;
use Illuminate\Database\Eloquent\Factories\Factory;

class EstadoCuentaFactory extends Factory
{
    protected $model = EstadoCuenta::class;

    public function definition(): array
    {
        $tipoConsulta = $this->faker->randomElement(['empresa', 'inmueble']);
        
        $baseData = [
            'tipo_consulta' => $tipoConsulta,
            'distrito' => $this->faker->randomElement(['San Rafael Obrajuelo', 'San Juan Nonualco', 'Zacatecoluca']),
            'correo' => $this->faker->unique()->safeEmail(),
            'codigo_seguimiento' => 'EC-' . date('Y') . '-' . str_pad($this->faker->unique()->numberBetween(1, 99999), 5, '0', STR_PAD_LEFT),
            'estado' => $this->faker->randomElement(['pendiente', 'en_proceso', 'completado', 'rechazado']),
        ];

        if ($tipoConsulta === 'empresa') {
            return array_merge($baseData, [
                'nombre_contribuyente' => $this->faker->company(),
                'tipo_persona' => $this->faker->randomElement(['propietario', 'representante', 'apoderado']),
                'direccion' => $this->faker->address(),
                'denominacion_comercial' => $this->faker->companySuffix() . ' ' . $this->faker->word(),
                'nit_dui' => $this->faker->numerify('####-######-###-#'),
                'matricula_inmueble' => $this->faker->optional()->numerify('MAT-####-####'),
            ]);
        } else {
            return array_merge($baseData, [
                'nombre_propietario' => $this->faker->name(),
                'dui_nit_inmueble' => $this->faker->numerify('########-#'),
                'direccion_inmueble' => $this->faker->address(),
                'matricula_inmueble' => $this->faker->numerify('CNR-####-#####'),
            ]);
        }
    }

    public function empresa(): static
    {
        return $this->state(fn (array $attributes) => [
            'tipo_consulta' => 'empresa',
            'nombre_contribuyente' => $this->faker->company(),
            'tipo_persona' => 'propietario',
            'direccion' => $this->faker->address(),
            'denominacion_comercial' => $this->faker->companySuffix(),
            'nit_dui' => $this->faker->numerify('####-######-###-#'),
        ]);
    }

    public function inmueble(): static
    {
        return $this->state(fn (array $attributes) => [
            'tipo_consulta' => 'inmueble',
            'nombre_propietario' => $this->faker->name(),
            'dui_nit_inmueble' => $this->faker->numerify('########-#'),
            'direccion_inmueble' => $this->faker->address(),
            'matricula_inmueble' => $this->faker->numerify('CNR-####-#####'),
        ]);
    }

    public function pendiente(): static
    {
        return $this->state(fn (array $attributes) => [
            'estado' => 'pendiente',
        ]);
    }

    public function completado(): static
    {
        return $this->state(fn (array $attributes) => [
            'estado' => 'completado',
        ]);
    }
}
