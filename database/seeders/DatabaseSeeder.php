<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Create 3 Suppliers
        \App\Models\Supplier::factory(3)->create()->each(function (\App\Models\Supplier $supplier) {
            
            // For each Supplier, create 2 to 4 Layups
            \App\Models\CltLayup::factory(rand(2, 4))->create([
                'supplier_id' => $supplier->id,
            ])->each(function (\App\Models\CltLayup $layup) {
                
                // For each Layup, create 3 to 7 Layers
                for ($i = 1; $i <= rand(3, 7); $i++) {
                    \App\Models\CltLayer::factory()->create([
                        'layup_id' => $layup->id,
                        'layer_order' => $i,
                    ]);
                }
            });
        });
    }
}
