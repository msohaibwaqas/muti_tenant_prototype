<?php

namespace Modules\Inventory\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;
use App\Traits\TenantScoped;

class Warehous extends Model
{
    use HasFactory, Loggable, TenantScoped;

    protected $table = 'warehouses';
    protected $guarded = ['id'];
    public $timestamps = false;
}
