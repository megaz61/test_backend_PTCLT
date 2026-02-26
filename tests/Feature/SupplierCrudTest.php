<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Supplier;
use App\Models\CltLayup;
use App\Models\CltLayer;

class SupplierCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
    }

    public function test_it_can_fetch_all_suppliers(): void
    {
        Supplier::factory(3)->create();
        
        $response = $this->getJson('/api/suppliers');
        
        $response->assertStatus(200)
                 ->assertJsonCount(3);
    }

    public function test_it_creates_a_new_supplier(): void
    {
        $response = $this->postJson('/api/suppliers', [
            'name' => 'Acme Wood'
        ]);
        
        $response->assertStatus(201)
                 ->assertJsonPath('name', 'Acme Wood');
                 
        $this->assertDatabaseHas('suppliers', [
            'name' => 'Acme Wood'
        ]);
    }

    public function test_it_prevents_creating_supplier_with_duplicate_name(): void
    {
        Supplier::factory()->create(['name' => 'Unique Timber']);
        
        $response = $this->postJson('/api/suppliers', [
            'name' => 'Unique Timber'
        ]);
        
        $response->assertStatus(422)
                 ->assertJsonValidationErrors('name');
    }

    public function test_it_creates_a_new_layup_for_a_supplier(): void
    {
        $supplier = Supplier::factory()->create();
        
        $response = $this->postJson("/api/suppliers/{$supplier->id}/layups", [
            'name' => 'Floor Panel 1'
        ]);
        
        $response->assertStatus(201);
        
        $this->assertDatabaseHas('clt_layups', [
            'supplier_id' => $supplier->id,
            'name' => 'Floor Panel 1'
        ]);
    }

    public function test_it_prevents_duplicate_layup_names_per_supplier(): void
    {
        $supplier = Supplier::factory()->create();
        CltLayup::factory()->create([
            'supplier_id' => $supplier->id, 
            'name' => 'Wall Panel'
        ]);
        
        // Exact same layup
        $response = $this->postJson("/api/suppliers/{$supplier->id}/layups", [
            'name' => 'Wall Panel'
        ]);
        
        $response->assertStatus(422)
                 ->assertJsonValidationErrors('name');

        // But another supplier can have it
        $supplier2 = Supplier::factory()->create();
        $response2 = $this->postJson("/api/suppliers/{$supplier2->id}/layups", [
            'name' => 'Wall Panel'
        ]);
        
        $response2->assertStatus(201);
    }

    public function test_it_adds_a_layer_correctly_with_validations(): void
    {
        $supplier = Supplier::factory()->create();
        $layup = CltLayup::factory()->create(['supplier_id' => $supplier->id]);

        $response = $this->postJson("/api/suppliers/{$supplier->id}/layups/{$layup->id}/layers", [
            'layer_order' => 1,
            'thickness' => 15.5,
            'width' => 100,
            'angle' => 90
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('clt_layers', [
            'layup_id' => $layup->id,
            'layer_order' => 1
        ]);

        // Test layer order duplicate
        $response2 = $this->postJson("/api/suppliers/{$supplier->id}/layups/{$layup->id}/layers", [
            'layer_order' => 1,
            'thickness' => 20,
            'width' => 100,
            'angle' => 0
        ]);
        
        $response2->assertStatus(422)
                  ->assertJsonValidationErrors('layer_order');
    }
}
