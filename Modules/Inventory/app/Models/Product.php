<?php

namespace Modules\Inventory\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;
use App\Traits\TenantScoped;

class Product extends Model
{
    use HasFactory, Loggable, TenantScoped;

    protected $table = 'products';
    protected $guarded = ['id'];
    public $timestamps = false;
}
