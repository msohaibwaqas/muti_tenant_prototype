<?php

namespace Modules\HR\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;
use App\Traits\TenantScoped;

class SalaryComponent extends Model
{
    use HasFactory, Loggable, TenantScoped;

    protected $table = 'salary_components';
    protected $guarded = ['id'];
    public $timestamps = false;
}
