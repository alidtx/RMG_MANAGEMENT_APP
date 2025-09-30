<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Note;
use App\Models\User;
use App\Models\Fabric;

class NoteSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first();
        $fabrics = Fabric::all();

        for ($i = 0; $i < 10; $i++) {
            $fabric = $fabrics[$i % $fabrics->count()]; 

            Note::factory()->create([
                'noteable_id' => $fabric->id,
                'added_by' => $admin->id
            ]);
        }
    }
}
