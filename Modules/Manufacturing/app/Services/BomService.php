<?php

namespace Modules\Manufacturing\app\Services;

use App\Services\BaseService;
use Modules\Manufacturing\app\Models\BomTemplate;
use Illuminate\Support\Facades\DB;

class BomService extends BaseService
{
    public function __construct(BomTemplate $bomTemplate)
    {
        $this->model = $bomTemplate;
    }

    /**
     * Calculate the estimated material cost of a BOM template
     */
    public function calculateMaterialCost(int $bomId): float
    {
        return DB::transaction(function () use ($bomId) {
            $bom = $this->model->with('components')->find($bomId);
            if (!$bom) return 0.0;

            $totalMaterialCost = 0;
            foreach ($bom->components as $component) {
                if ($component->component_type === 'Material' && $component->raw_material_id) {
                    $product = DB::table('products')->find($component->raw_material_id);
                    $costPrice = $product ? (float)$product->cost_price : 0.0;
                    $totalMaterialCost += ($component->quantity * $costPrice);
                }
            }

            return (float) $totalMaterialCost;
        });
    }
}
