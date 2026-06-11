<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Commodity\Impl\Models\Commodity;
use Modules\MasterData\Impl\Models\Department;
use Modules\Vendor\Impl\Models\Vendor;
use Tests\TestCase;

class ProcurementFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_and_retrieve_purchase_order_with_modular_integration()
    {
        // 1. Seed Master Data (Department)
        $department = Department::create([
            'name' => 'IT Department',
            'code' => 'DEPT-IT',
            'is_active' => true,
        ]);

        // 2. Seed Vendor
        $vendor = Vendor::create([
            'name' => 'Global Technology Corp',
            'code' => 'VND-GTC',
            'email' => 'sales@globaltech.com',
            'is_active' => true,
        ]);

        // 3. Seed Commodities
        $commodity1 = Commodity::create([
            'name' => 'MacBook Pro M3',
            'sku' => 'LAP-MBP-M3',
            'price' => 2000.00,
            'stock' => 10,
        ]);

        $commodity2 = Commodity::create([
            'name' => 'Dell UltraSharp 27"',
            'sku' => 'MON-DELL-27',
            'price' => 500.00,
            'stock' => 5,
        ]);

        // 4. Create Purchase Order via API Request
        $payload = [
            'vendor_id' => $vendor->id,
            'department_id' => $department->id,
            'items' => [
                [
                    'commodity_id' => $commodity1->id,
                    'quantity' => 2, // Total: 4000.00
                ],
                [
                    'commodity_id' => $commodity2->id,
                    'quantity' => 1, // Total: 500.00
                ],
            ],
        ];

        $response = $this->postJson('/api/procurement/orders', $payload);

        $response->assertStatus(201);
        $response->assertJsonStructure([
            'id',
            'po_number',
            'vendor_id',
            'department_id',
            'total_amount',
            'status',
            'items' => [
                '*' => [
                    'id',
                    'purchase_order_id',
                    'commodity_id',
                    'quantity',
                    'unit_price',
                    'total_price',
                ],
            ],
        ]);

        // Assert purchase order was saved in database
        $this->assertDatabaseHas('purchase_orders', [
            'vendor_id' => $vendor->id,
            'department_id' => $department->id,
            'total_amount' => 4500.00,
            'status' => 'APPROVED',
        ]);

        // Assert stock of commodities was decremented
        $this->assertDatabaseHas('commodities', [
            'id' => $commodity1->id,
            'stock' => 8,
        ]);

        $this->assertDatabaseHas('commodities', [
            'id' => $commodity2->id,
            'stock' => 4,
        ]);

        // 5. Retrieve Purchase Orders and check enhanced modular response
        $getOrdersResponse = $this->getJson('/api/procurement/orders');

        $getOrdersResponse->assertStatus(200);

        $data = $getOrdersResponse->json();
        $this->assertCount(1, $data);

        // Check that Vendor details from Vendor module are populated
        $this->assertEquals('Global Technology Corp', $data[0]['vendor']['name']);

        // Check that Department details from MasterData module are populated
        $this->assertEquals('IT Department', $data[0]['department']['name']);

        // Check that Commodity details from Commodity module are populated
        $this->assertEquals('MacBook Pro M3', $data[0]['items'][0]['commodity']['name']);
        $this->assertEquals('Dell UltraSharp 27"', $data[0]['items'][1]['commodity']['name']);
    }

    public function test_cannot_create_purchase_order_if_stock_insufficient()
    {
        $department = Department::create([
            'name' => 'IT Department',
            'code' => 'DEPT-IT',
            'is_active' => true,
        ]);

        $vendor = Vendor::create([
            'name' => 'Global Technology Corp',
            'code' => 'VND-GTC',
            'email' => 'sales@globaltech.com',
            'is_active' => true,
        ]);

        $commodity = Commodity::create([
            'name' => 'MacBook Pro M3',
            'sku' => 'LAP-MBP-M3',
            'price' => 2000.00,
            'stock' => 1,
        ]);

        $payload = [
            'vendor_id' => $vendor->id,
            'department_id' => $department->id,
            'items' => [
                [
                    'commodity_id' => $commodity->id,
                    'quantity' => 5, // Exceeds stock of 1
                ],
            ],
        ];

        $response = $this->postJson('/api/procurement/orders', $payload);

        $response->assertStatus(422);
        $response->assertJsonFragment([
            'message' => 'Stok tidak cukup untuk commodity: MacBook Pro M3.',
        ]);
    }
}
