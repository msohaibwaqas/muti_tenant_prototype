<?php

namespace Modules\Specialized\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;

class PrescriptionLine extends Model
{
    use HasFactory, Loggable;

    protected $table = 'prescription_lines';
    protected $guarded = ['id'];
    public $timestamps = false;
}
