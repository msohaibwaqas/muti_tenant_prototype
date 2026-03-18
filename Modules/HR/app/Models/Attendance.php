<?php

namespace Modules\HR\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;
use App\Traits\TenantScoped;
use App\Traits\HasLocalUuid;

class Attendance extends Model
{
    use HasFactory, Loggable, TenantScoped, HasLocalUuid;

    protected $table = 'attendances';
    protected $guarded = ['id'];
    public $timestamps = false;
}
