<?php

namespace Modules\Manufacturing\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;

class RoutingOperation extends Model
{
    use HasFactory, Loggable;

    protected $table = 'routing_operations';
    protected $guarded = ['id'];
    public $timestamps = false;
}
