<?php

namespace Modules\Inventory\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;
use App\Traits\TenantScoped;

class Unit extends Model
{
    use HasFactory, Loggable, TenantScoped;

    protected $table = 'units';
    protected $guarded = ['id'];
    public $timestamps = false;
}
