<?php

namespace Modules\Education\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;

class ExamSchedule extends Model
{
    use HasFactory, Loggable;

    protected $table = 'exam_schedules';
    protected $guarded = ['id'];
    public $timestamps = false;
}
