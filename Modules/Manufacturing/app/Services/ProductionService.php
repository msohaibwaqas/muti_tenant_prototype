<?php

namespace Modules\Manufacturing\app\Services;

use App\Services\BaseService;
use Modules\Manufacturing\app\Models\ProductionOrder;
use Modules\Inventory\app\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class ProductionService extends BaseService
{
    public function __construct(ProductionOrder $productionOrder)
    {
        $this->model = $productionOrder;
    }

    /**
     * Start production: Consume raw materials and update status
     */
    public function startProduction(int $orderId): bool
    {
        return DB::transaction(function () use ($orderId) {
            $order = $this->model->lockForUpdate()->find($orderId);
            if (!$order || $order->status !== 'Planned') return false;

            // Fetch BOM components
            $bom = DB::table('bom_templates')->where('id', $order->bom_id)->first();
            $components = DB::table('bom_components')->where('bom_id', $order->bom_id)->get();

            foreach ($components as $component) {
                if ($component->component_type === 'Material' && $component->raw_material_id) {
                    // Generate Stock Movement (Out) for raw materials
                    StockMovement::create([
                        'business_id' => $order->business_id,
                        'product_id'  => $component->raw_material_id,
                        'type'        => 'Out',
                        'quantity'    => $component->quantity * ($order->planned_qty / $bom->output_quantity),
                        'created_at'  => now(),
                    ]);
                }
            }

            $order->update([
                'status' => 'In-Progress'
                // start_date column is not in production_orders, so we skip it.
            ]);

            return true;
        });
    }
}
