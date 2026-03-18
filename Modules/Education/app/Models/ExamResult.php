<?php

namespace Modules\Education\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;

class ExamResult extends Model
{
    use HasFactory, Loggable;

    protected $table = 'exam_results';
    protected $guarded = ['id'];
    public $timestamps = false;
}
