<?php

namespace Modules\Manufacturing\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;
use App\Traits\TenantScoped;

class QualityCheck extends Model
{
    use HasFactory, Loggable, TenantScoped;

    protected $table = 'quality_checks';
    protected $guarded = ['id'];
    public $timestamps = false;
}
