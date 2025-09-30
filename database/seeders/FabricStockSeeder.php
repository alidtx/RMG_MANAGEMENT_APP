<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\FabricStock;
use App\Models\User;
use App\Models\Fabric;
class FabricStockSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::first();
        $fabrics = Fabric::all();

        for ($i = 0; $i < 10; $i++) {
            $fabric = $fabrics[$i % $fabrics->count()]; 

            FabricStock::factory()->create([
                'fabric_id' => $fabric->id,
                'added_by' => $admin->id
            ]);
        }
    }
}
