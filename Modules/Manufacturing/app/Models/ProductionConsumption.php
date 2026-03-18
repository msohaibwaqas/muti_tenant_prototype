<?php

namespace Modules\Manufacturing\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;

class ProductionConsumption extends Model
{
    use HasFactory, Loggable;

    protected $table = 'production_consumptions';
    protected $guarded = ['id'];
    public $timestamps = false;
}
