<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;


class DatabaseSeeder extends Seeder
{
    public function run()
    {

     User::factory()->create([
            'name' => 'Admin',
            'email' => 'alirimon5@gmail.com',
            'password' => bcrypt('password'),
            'phone' => '+1234567890',
            'department' => 'Management',
        ]);
       
        $this->call(SupplierSeeder::class);
        $this->call(FabricSeeder::class);
        $this->call(FabricStockSeeder::class);
        $this->call(FabricBarcodeSeeder::class);
        $this->call(NoteSeeder::class);
      
    }
}
