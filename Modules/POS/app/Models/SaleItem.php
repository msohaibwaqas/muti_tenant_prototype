<?php

namespace Modules\POS\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;

class SaleItem extends Model
{
    use HasFactory, Loggable;

    protected $table = 'sale_items';
    protected $guarded = ['id'];
    public $timestamps = false;
}
