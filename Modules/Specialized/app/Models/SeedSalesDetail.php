<?php

namespace Modules\Specialized\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;

class SeedSalesDetail extends Model
{
    use HasFactory, Loggable;

    protected $table = 'seed_sales_details';
    protected $guarded = ['id'];
    public $timestamps = false;
}
