<?php

namespace Modules\Purchasing\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;

class PurchaseItem extends Model
{
    use HasFactory, Loggable;

    protected $table = 'purchase_items';
    protected $guarded = ['id'];
    public $timestamps = false;
}
