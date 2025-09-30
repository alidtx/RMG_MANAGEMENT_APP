<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Fabric;
use App\Models\User;
use App\Models\Supplier;

class FabricSeeder extends Seeder
{
    public function run(): void
    {    
        $admin = User::first();
        $suppliers = Supplier::all();

        for ($i = 0; $i < 10; $i++) {
            $supplier = $suppliers[$i % $suppliers->count()]; 

            Fabric::factory()->create([
                'supplier_id' => $supplier->id,
                'added_by' => $admin->id
            ]);
        }
    }
}
