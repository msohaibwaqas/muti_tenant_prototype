<?php

namespace Modules\Manufacturing\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;

class QualityCheckParameter extends Model
{
    use HasFactory, Loggable;

    protected $table = 'quality_check_parameters';
    protected $guarded = ['id'];
    public $timestamps = false;
}
