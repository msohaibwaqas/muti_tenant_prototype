<?php

namespace Modules\HR\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;

class EmployeeSalary extends Model
{
    use HasFactory, Loggable;

    protected $table = 'employee_salaries';
    protected $guarded = ['id'];
    public $timestamps = false;
}
