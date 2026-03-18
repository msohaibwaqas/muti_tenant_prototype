<?php

namespace Modules\Education\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;

class LibraryIssue extends Model
{
    use HasFactory, Loggable;

    protected $table = 'library_issues';
    protected $guarded = ['id'];
    public $timestamps = false;
}
