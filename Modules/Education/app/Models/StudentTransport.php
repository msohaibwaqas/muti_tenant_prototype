<?php

namespace Modules\Education\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;

class StudentTransport extends Model
{
    use HasFactory, Loggable;

    protected $table = 'student_transport';
    protected $guarded = ['id'];
    public $timestamps = false;
}
