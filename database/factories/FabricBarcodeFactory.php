<?php

namespace Database\Factories;

use App\Models\FabricBarcode;
use Illuminate\Database\Eloquent\Factories\Factory;

class FabricBarcodeFactory extends Factory
{
    protected $model = FabricBarcode::class;

    public function definition(): array
    {
        return [
            'barcode' => $this->faker->unique()->ean13, 
            'barcode_image_path' => $this->faker->optional()->imageUrl(200, 200, 'barcode', true, 'Barcode'),
            'is_printed' => $this->faker->boolean(30), 
            'printed_at' => $this->faker->boolean(30) ? $this->faker->dateTimeThisYear() : null,
        ];
    }
}
