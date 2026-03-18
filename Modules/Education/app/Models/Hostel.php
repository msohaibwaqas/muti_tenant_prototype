<?php

namespace Modules\Education\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;
use App\Traits\TenantScoped;

class Hostel extends Model
{
    use HasFactory, Loggable, TenantScoped;

    protected $table = 'hostels';
    protected $guarded = ['id'];
    public $timestamps = false;
}
