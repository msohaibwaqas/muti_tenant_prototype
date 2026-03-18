<?php

namespace Modules\Accounting\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;

class JournalLine extends Model
{
    use HasFactory, Loggable;

    protected $table = 'journal_lines';
    protected $guarded = ['id'];
    public $timestamps = false;
}
