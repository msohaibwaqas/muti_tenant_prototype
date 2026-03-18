<?php

namespace Modules\Accounting\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;
use App\Traits\TenantScoped;

class ExpenseCategory extends Model
{
    use HasFactory, Loggable, TenantScoped;

    protected $table = 'expense_categories';
    protected $guarded = ['id'];
    public $timestamps = false;
}
