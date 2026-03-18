<?php

namespace Modules\HR\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;

class PayrollSlip extends Model
{
    use HasFactory, Loggable;

    protected $table = 'payroll_slips';
    protected $guarded = ['id'];
    public $timestamps = false;
}
