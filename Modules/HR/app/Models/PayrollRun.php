<?php

namespace Modules\HR\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;
use App\Traits\TenantScoped;

class PayrollRun extends Model
{
    use HasFactory, Loggable, TenantScoped;

    protected $table = 'payroll_runs';
    protected $guarded = ['id'];
    public $timestamps = false;
}
