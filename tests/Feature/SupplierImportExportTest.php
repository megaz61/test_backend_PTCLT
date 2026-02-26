<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Supplier;
use App\Models\CltLayup;
use App\Models\CltLayer;

class SupplierImportExportTest extends TestCase
{
    use RefreshDatabase;

    private Supplier $supplier;
    private CltLayup $layup;
    private CltLayer $layer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->supplier = Supplier::factory()->create(['name' => 'Original Supplier']);
        $this->layup = CltLayup::factory()->create([
            'supplier_id' => $this->supplier->id,
            'name' => 'Existing Layup'
        ]);
        $this->layer = CltLayer::factory()->create([
            'layup_id' => $this->layup->id,
            'layer_order' => 1,
            'thickness' => 10,
            'width' => 100,
            'angle' => 90
        ]);
    }

    public function test_it_exports_a_supplier_with_nested_layups_and_layers(): void
    {
        $response = $this->getJson("/api/suppliers/{$this->supplier->id}/export");

        $response->assertStatus(200)
                 ->assertJsonPath('name', 'Original Supplier')
                 ->assertJsonPath('layups.0.name', 'Existing Layup')
                 ->assertJsonPath('layups.0.layers.0.layer_order', 1);
    }

    public function test_it_successfully_imports_a_new_supplier_without_conflicts(): void
    {
        $importData = [
            'name' => 'New Imported Supplier',
            'layups' => [
                [
                    'name' => 'New Layup 1',
                    'layers' => [
                        ['layer_order' => 1, 'thickness' => 15, 'width' => 150, 'angle' => 0]
                    ]
                ]
            ]
        ];

        $response = $this->postJson('/api/suppliers/import', [
            'data' => $importData,
            'strategy' => 'skip'
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('suppliers', ['name' => 'New Imported Supplier']);
        $this->assertDatabaseHas('clt_layups', ['name' => 'New Layup 1']);
        $this->assertDatabaseHas('clt_layers', ['thickness' => 15]);
    }

    public function test_it_rejects_import_when_strategy_is_reject_and_layup_conflicts(): void
    {
        $importData = [
            'name' => 'Original Supplier',
            'layups' => [
                [
                    'name' => 'Existing Layup', // CONFLICT
                    'layers' => []
                ]
            ]
        ];

        $response = $this->postJson('/api/suppliers/import', [
            'data' => $importData,
            'strategy' => 'reject'
        ]);

        $response->assertStatus(422);
        
        $responseContent = $response->json();
        $this->assertEquals('Import failed', $responseContent['message']);
        $this->assertStringContainsString('already exists', $responseContent['error']);
    }

    public function test_it_correctly_applies_overwrite_strategy_on_conflicted_layer_dimensions(): void
    {
        $importData = [
            'name' => 'Original Supplier',
            'layups' => [
                [
                    'name' => 'Existing Layup', 
                    'layers' => [
                        ['layer_order' => 1, 'thickness' => 999, 'width' => 999, 'angle' => 45]
                    ]
                ]
            ]
        ];

        $response = $this->postJson('/api/suppliers/import', [
            'data' => $importData,
            'strategy' => 'overwrite'
        ]);

        $response->assertStatus(200);
        
        $this->assertDatabaseHas('clt_layers', [
            'layup_id' => $this->layup->id,
            'layer_order' => 1,
            'thickness' => 999,
            'width' => 999,
        ]);
    }
}
