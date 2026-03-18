<?php

namespace Modules\POS\app\Services;

use App\Services\BaseService;
use Modules\POS\app\Models\Sale;
use Modules\POS\app\Models\SaleItem;
use Modules\POS\app\Models\SalePayment;
use Modules\Inventory\app\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SaleService extends BaseService
{
    public function __construct(Sale $sale)
    {
        $this->model = $sale;
    }

    /**
     * Complete a POS sale: Atomic transaction for Sale, Items, Inventory, and Payments
     */
    public function completeSale(array $saleData): Sale
    {
        return DB::transaction(function () use ($saleData) {
            // 1. Create Sale
            $sale = $this->model->create([
                'business_id'  => Auth::user()->business_id,
                'invoice_no'   => 'INV-' . strtoupper(uniqid()),
                'customer_id'  => $saleData['customer_id'] ?? null,
                'total_amount' => $saleData['total_amount'],
                'sale_type'    => $saleData['sale_type'] ?? 'Retail',
                'sale_date'    => now(),
            ]);

            // 2. Process Items
            foreach ($saleData['items'] as $item) {
                SaleItem::create([
                    'sale_id'    => $sale->id,
                    'product_id' => $item['product_id'],
                    'quantity'   => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'cost_price' => $item['cost_price'] ?? 0.0,
                ]);

                // 3. Deduct Inventory
                StockMovement::create([
                    'business_id' => $sale->business_id,
                    'product_id'  => $item['product_id'],
                    'type'        => 'Out',
                    'quantity'    => $item['quantity'],
                    'created_at'  => now(),
                ]);
            }

            // 4. Process Payment
            SalePayment::create([
                'sale_id' => $sale->id,
                'method'  => $saleData['payment_method'] ?? 'Cash',
                'amount'  => $saleData['total_amount'],
            ]);

            return $sale;
        });
    }
}
