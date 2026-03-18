<?php

namespace Modules\Education\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;

class TimetableSlot extends Model
{
    use HasFactory, Loggable;

    protected $table = 'timetable_slots';
    protected $guarded = ['id'];
    public $timestamps = false;
}
