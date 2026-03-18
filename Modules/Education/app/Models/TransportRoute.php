<?php

namespace Modules\Education\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;
use App\Traits\TenantScoped;

class TransportRoute extends Model
{
    use HasFactory, Loggable, TenantScoped;

    protected $table = 'transport_routes';
    protected $guarded = ['id'];
    public $timestamps = false;
}
