<?php

namespace Modules\Specialized\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;
use App\Traits\TenantScoped;

class Notification extends Model
{
    use HasFactory, Loggable, TenantScoped;

    protected $table = 'notifications';
    protected $guarded = ['id'];
    public $timestamps = false;
}
