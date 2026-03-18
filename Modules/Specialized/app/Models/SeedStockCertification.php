<?php

namespace Modules\Specialized\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;
use App\Traits\TenantScoped;

class SeedStockCertification extends Model
{
    use HasFactory, Loggable, TenantScoped;

    protected $table = 'seed_stock_certifications';
    protected $guarded = ['id'];
    public $timestamps = false;
}
