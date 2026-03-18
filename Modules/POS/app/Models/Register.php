<?php

namespace Modules\POS\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;
use App\Traits\TenantScoped;

class Register extends Model
{
    use HasFactory, Loggable, TenantScoped;

    protected $table = 'registers';
    protected $guarded = ['id'];
    public $timestamps = false;
}
