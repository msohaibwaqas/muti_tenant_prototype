<?php

namespace Modules\Education\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;

class HostelRoom extends Model
{
    use HasFactory, Loggable;

    protected $table = 'hostel_rooms';
    protected $guarded = ['id'];
    public $timestamps = false;
}
