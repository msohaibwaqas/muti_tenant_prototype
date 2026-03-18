<?php

namespace Modules\Accounting\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;

class RegisterSession extends Model
{
    use HasFactory, Loggable;

    protected $table = 'register_sessions';
    protected $guarded = ['id'];
    public $timestamps = false;
}
