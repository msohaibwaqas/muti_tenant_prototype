<?php

namespace Modules\Accounting\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;
use App\Traits\TenantScoped;

class AccountGroup extends Model
{
    use HasFactory, Loggable, TenantScoped;

    protected $table = 'account_groups';
    protected $guarded = ['id'];
    public $timestamps = false;
}
