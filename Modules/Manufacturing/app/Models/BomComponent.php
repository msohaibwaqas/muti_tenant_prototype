<?php

namespace Modules\Manufacturing\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;

class BomComponent extends Model
{
    use HasFactory, Loggable;

    protected $table = 'bom_components';
    protected $guarded = ['id'];
    public $timestamps = false;
}
