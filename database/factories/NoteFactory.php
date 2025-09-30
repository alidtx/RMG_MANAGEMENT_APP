<?php

namespace Database\Factories;

use App\Models\Note;
use App\Models\User;
use App\Models\Fabric;
use Illuminate\Database\Eloquent\Factories\Factory;

class NoteFactory extends Factory
{
    protected $model = Note::class;

    public function definition(): array
    {
    
        return [
            'content' => $this->faker->sentence,
            'noteable_type' => Fabric::class,
        ];
    }
}
