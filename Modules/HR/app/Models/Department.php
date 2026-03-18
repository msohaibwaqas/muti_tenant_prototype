<?php

namespace Modules\HR\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;
use App\Traits\TenantScoped;

class Department extends Model
{
    use HasFactory, Loggable, TenantScoped;

    protected $table = 'departments';
    protected $guarded = ['id'];
    public $timestamps = false;
}
