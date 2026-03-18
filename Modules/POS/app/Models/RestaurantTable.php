<?php

namespace Modules\POS\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;
use App\Traits\TenantScoped;

class RestaurantTable extends Model
{
    use HasFactory, Loggable, TenantScoped;

    protected $table = 'restaurant_tables';
    protected $guarded = ['id'];
    public $timestamps = false;
}
