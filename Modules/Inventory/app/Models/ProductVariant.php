<?php

namespace Modules\Inventory\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;

class ProductVariant extends Model
{
    use HasFactory, Loggable;

    protected $table = 'product_variants';
    protected $guarded = ['id'];
    public $timestamps = false;
}
