<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Business;
use App\Models\Plan;
use Modules\Inventory\app\Models\Product;
use Modules\Manufacturing\app\Models\BomTemplate;
use Modules\Manufacturing\app\Models\BomComponent;
use Modules\Manufacturing\app\Services\BomService;
use Illuminate\Support\Facades\Auth;

class BomCostingTest extends TestCase
{
    use RefreshDatabase;

    public function test_bom_cost_calculation_is_accurate()
    {
        $plan = Plan::create(['name' => 'Pro', 'price' => 10, 'status' => 'Active']);
        $business = Business::create([
            'name'          => 'Factory', 
            'slug'          => 'factory', 
            'business_type' => 'Manufacturing', 
            'plan_id'       => $plan->id
        ]);
        
        $user = \App\Models\User::create([
            'business_id' => $business->id,
            'name'        => 'Admin',
            'username'    => 'factory_admin',
            'email'       => 'admin@factory.com',
            'password'    => bcrypt('pass')
        ]);
        Auth::login($user);

        $product = Product::create([
            'business_id' => $business->id, 
            'name'        => 'Finished Goods', 
            'sku'         => 'FG-1'
        ]);
        
        $rawMaterial = Product::create([
            'business_id' => $business->id, 
            'name'        => 'Raw Material', 
            'sku'         => 'RM-1',
            'cost_price'  => 20.0
        ]);

        $bom = BomTemplate::create([
            'business_id'     => $business->id,
            'product_id'      => $product->id,
            'output_quantity' => 1
        ]);

        BomComponent::create([
            'bom_id'          => $bom->id,
            'component_type'  => 'Material',
            'raw_material_id' => $rawMaterial->id,
            'quantity'        => 2
        ]);

        $bomService = app(BomService::class);
        $totalCost = $bomService->calculateMaterialCost($bom->id);

        // 2 * 20 = 40
        $this->assertEquals(40.0, $totalCost);
    }
}
