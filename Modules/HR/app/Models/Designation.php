<?php

namespace Modules\HR\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;
use App\Traits\TenantScoped;

class Designation extends Model
{
    use HasFactory, Loggable, TenantScoped;

    protected $table = 'designations';
    protected $guarded = ['id'];
    public $timestamps = false;
}
