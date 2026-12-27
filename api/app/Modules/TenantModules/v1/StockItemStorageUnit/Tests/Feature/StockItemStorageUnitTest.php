<?php

namespace App\Modules\TenantModules\v1\StockItemStorageUnit\Tests\Feature;

use App\Modules\TenantModules\v1\StockItemStorageUnit\Models\StockItemStorageUnit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockItemStorageUnitTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_stock_item_storage_units(): void
    {
        $response = $this->getJson('/api/stock_item_storage_units');
        $response->assertStatus(200)
            ->assertJsonStructure([
                'data',
                'status',
                'code',
                'message',
            ]);
    }

    public function test_can_create_stock_item_storage_unit(): void
    {
        $data = ['name' => 'Test StockItemStorageUnit'];

        $response = $this->postJson('/api/stock_item_storage_units', $data);
        $response->assertStatus(201)
            ->assertJsonStructure([
                'data',
                'status',
                'code',
                'message',
            ]);

        $this->assertDatabaseHas('stock_item_storage_units', $data);
    }

    public function test_can_show_stock_item_storage_unit(): void
    {
        $StockItemStorageUnit = StockItemStorageUnit::factory()->create();

        $response = $this->getJson('/api/stock_item_storage_units/'.$StockItemStorageUnit->id);
        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'name',
                    'created_at',
                    'updated_at',
                ],
                'status',
                'code',
                'message',
            ]);
    }

    public function test_can_update_stock_item_storage_unit(): void
    {
        $StockItemStorageUnit = StockItemStorageUnit::factory()->create();
        $data = ['name' => 'Updated StockItemStorageUnit'];

        $response = $this->putJson('/api/stock_item_storage_units/'.$StockItemStorageUnit->id, $data);
        $response->assertStatus(200)
            ->assertJsonStructure([
                'data',
                'status',
                'code',
                'message',
            ]);

        $this->assertDatabaseHas('stock_item_storage_units', $data);
    }

    public function test_can_delete_stock_item_storage_unit(): void
    {
        $StockItemStorageUnit = StockItemStorageUnit::factory()->create();

        $response = $this->deleteJson('/api/stock_item_storage_units/'.$StockItemStorageUnit->id);
        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'code',
                'message',
            ]);

        $this->assertDatabaseMissing('stock_item_storage_units', ['id' => $StockItemStorageUnit->id]);
    }

    public function test_validation_errors_on_create(): void
    {
        $response = $this->postJson('/api/stock_item_storage_units', []);
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name']);
    }
}
