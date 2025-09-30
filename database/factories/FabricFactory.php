<?php

namespace Database\Factories;

use App\Models\Fabric;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class FabricFactory extends Factory
{
    protected $model = Fabric::class;

    public function definition(): array
    {
        return [
            'fabric_no' => strtoupper($this->faker->bothify('FAB###')),
            'composition' => $this->faker->randomElement([
                '100% Cotton',
                'Cotton/Polyester Blend',
                'Linen',
                'Rayon',
                'Silk Blend'
            ]),
            'gsm' => $this->faker->numberBetween(80, 400),
            'qty' => $this->faker->randomFloat(2, 10, 500), 
            'cuttable_width' => $this->faker->randomFloat(2, 40, 80), 
            'production_type' => $this->faker->randomElement(['Sample Yardage', 'SMS', 'Bulk']),
            'construction' => $this->faker->sentence,
            'color_pantone_code' => $this->faker->hexColor,
            'weave_type' => $this->faker->randomElement(['Plain', 'Twill', 'Satin', 'Jacquard']),
            'finish_type' => $this->faker->randomElement(['Soft Finish', 'Stiff Finish', 'Water Repellent']),
            'dyeing_method' => $this->faker->randomElement(['Reactive', 'Vat', 'Sulfur', 'Pigment']),
            'printing_method' => $this->faker->randomElement(['Screen', 'Digital', 'Block', 'Sublimation']),
            'lead_time' => $this->faker->numberBetween(7, 60), 
            'moq' => $this->faker->randomFloat(2, 100, 1000),
            'shrinkage' => $this->faker->randomFloat(2, 0, 10), 
            'remarks' => $this->faker->sentence,
            'fabric_selected_by' => $this->faker->name,
            'image_path' => $this->faker->optional()->imageUrl(640, 480, 'fabric', true, 'Fabrics'),
            'barcode' => strtoupper($this->faker->unique()->bothify('BAR#######')),
            'updated_by' => null,
        ];
    }
}
