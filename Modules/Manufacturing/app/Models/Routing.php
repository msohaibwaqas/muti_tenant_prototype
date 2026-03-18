<?php

namespace Modules\Manufacturing\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;
use App\Traits\TenantScoped;

class Routing extends Model
{
    use HasFactory, Loggable, TenantScoped;

    protected $table = 'routings';
    protected $guarded = ['id'];
    public $timestamps = false;
}
