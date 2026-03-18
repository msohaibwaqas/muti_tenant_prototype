<?php

namespace Modules\Specialized\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;
use App\Traits\TenantScoped;

class ColdChainLog extends Model
{
    use HasFactory, Loggable, TenantScoped;

    protected $table = 'cold_chain_log';
    protected $guarded = ['id'];
    public $timestamps = false;
}
