<?php

namespace Modules\Manufacturing\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;

class MachineLog extends Model
{
    use HasFactory, Loggable;

    protected $table = 'machine_logs';
    protected $guarded = ['id'];
    public $timestamps = false;
}
