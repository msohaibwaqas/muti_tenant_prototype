<?php

namespace Modules\Inventory\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;
use App\Traits\TenantScoped;
use App\Traits\HasLocalUuid;

class StockMovement extends Model
{
    use HasFactory, Loggable, TenantScoped, HasLocalUuid;

    protected $table = 'stock_movements';
    protected $guarded = ['id'];
    public $timestamps = false;
}
