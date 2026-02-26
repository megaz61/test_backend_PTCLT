<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CltLayer>
 */
class CltLayerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'layup_id' => \App\Models\CltLayup::factory(),
            'layer_order' => $this->faker->numberBetween(1, 10),
            'thickness' => $this->faker->randomFloat(2, 10, 50), // e.g. 10.50 mm
            'width' => $this->faker->randomFloat(2, 50, 300),   // e.g. 150.00 mm
            'angle' => $this->faker->randomElement([0, 90]),    // Standard wood grain angles
        ];
    }
}
