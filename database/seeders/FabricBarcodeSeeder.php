<?php

namespace Database\Seeders;

use App\Models\Fabric;
use Illuminate\Database\Seeder;
use App\Models\FabricBarcode;
use App\Models\User;


class FabricBarcodeSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first();
        $fabrics = Fabric::all();

        for ($i = 0; $i < 10; $i++) {
            $fabric = $fabrics[$i % $fabrics->count()]; 

            FabricBarcode::factory()->create([
                'fabric_id' => $fabric->id,
                'added_by' => $admin->id
            ]);
        }
    }
}
