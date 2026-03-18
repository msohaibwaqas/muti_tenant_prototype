<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Business;
use Modules\Inventory\app\Models\Product;
use Modules\POS\app\Services\SaleService;
use Modules\POS\app\Models\Sale;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class SaleTransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_complete_sale_updates_inventory_and_logs_audit()
    {
        // 1. Setup Data
        $plan = \App\Models\Plan::create(['name' => 'Basic', 'price' => 0, 'status' => 'Active']);
        $business = Business::create([
            'name'          => 'Test Business', 
            'slug'          => 'test-biz', 
            'business_type' => 'Retail', 
            'status'        => 'Active', 
            'plan_id'       => $plan->id
        ]);
        $user = User::create([
            'business_id' => $business->id,
            'name'        => 'Test User',
            'username'    => 'testuser',
            'email'       => 'test@example.com',
            'password'    => bcrypt('password'),
        ]);

        Auth::login($user);

        $product = Product::create([
            'business_id' => $business->id,
            'name'        => 'Test Product',
            'sku'         => 'PROD-1',
            'price'       => 100.0,
        ]);

        // 2. Execute Sale
        $saleService = app(SaleService::class);
        $saleData = [
            'total_amount'   => 200.0,
            'payment_method' => 'Cash',
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity'   => 2,
                    'unit_price' => 100.0,
                ]
            ]
        ];

        $sale = $saleService->completeSale($saleData);

        // 3. Verify Database
        $this->assertDatabaseHas('sales', ['id' => $sale->id, 'total_amount' => 200.0]);
        $this->assertDatabaseHas('sale_items', ['sale_id' => $sale->id, 'product_id' => $product->id, 'quantity' => 2.0]);
        $this->assertDatabaseHas('stock_movements', ['product_id' => $product->id, 'type' => 'Out', 'quantity' => 2.0]);

        // 4. Verify Audit Log
        $this->assertDatabaseHas('activity_logs', [
            'business_id' => $business->id,
            'action'      => 'Created Sale',
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'business_id' => $business->id,
            'action'      => 'Created SaleItem',
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'business_id' => $business->id,
            'action'      => 'Created StockMovement',
        ]);
    }
}
