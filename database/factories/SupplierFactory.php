<?php

namespace Database\Factories;

use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SupplierFactory extends Factory
{
    protected $model = Supplier::class;

    public function definition(): array
    {
        return [
            'country' => $this->faker->country,
            'company_name' => $this->faker->company,
            'code' => 'SUP' . $this->faker->unique()->regexify('[0-9]{6}'),
            'email' => $this->faker->safeEmail,
            'phone' => $this->faker->phoneNumber,
            'address' => $this->faker->address,
            'representative_name' => $this->faker->name,
            'representative_email' => $this->faker->safeEmail,
            'representative_phone' => $this->faker->phoneNumber,   
            'updated_by' => null,              
        ];
    }
}
