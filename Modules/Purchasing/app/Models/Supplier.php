<?php

namespace Modules\Purchasing\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;
use App\Traits\TenantScoped;

class Supplier extends Model
{
    use HasFactory, Loggable, TenantScoped;

    protected $table = 'suppliers';
    protected $guarded = ['id'];
    public $timestamps = false;
}
