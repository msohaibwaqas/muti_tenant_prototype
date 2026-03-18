<?php

namespace Modules\Inventory\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;

class StockTransferItem extends Model
{
    use HasFactory, Loggable;

    protected $table = 'stock_transfer_items';
    protected $guarded = ['id'];
    public $timestamps = false;
}
