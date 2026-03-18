<?php

namespace Modules\Education\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;

class SectionSubject extends Model
{
    use HasFactory, Loggable;

    protected $table = 'section_subjects';
    protected $guarded = ['id'];
    public $timestamps = false;
}
