<?php

namespace Modules\Accounting\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;
use App\Traits\TenantScoped;

class JournalEntry extends Model
{
    use HasFactory, Loggable, TenantScoped;

    protected $table = 'journal_entries';
    protected $guarded = ['id'];
    public $timestamps = false;
}
