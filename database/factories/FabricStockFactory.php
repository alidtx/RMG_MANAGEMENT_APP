<?php

namespace Database\Factories;

use App\Models\FabricStock;
use App\Models\Fabric;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class FabricStockFactory extends Factory
{
    protected $model = FabricStock::class;

    public function definition(): array
    {
        return [
            'transaction_type' => $this->faker->randomElement(['in', 'out']),
            'quantity' => $this->faker->numberBetween(10, 100),
            'roll_number' => 'ROLL-' . strtoupper(uniqid()),
            'lot_number' => 'LOT-' . date('Ymd'),
            'remarks' => $this->faker->sentence,
        ];
    }
}
