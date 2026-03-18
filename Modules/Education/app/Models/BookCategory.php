<?php

namespace Modules\Education\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;
use App\Traits\TenantScoped;

class BookCategory extends Model
{
    use HasFactory, Loggable, TenantScoped;

    protected $table = 'book_categories';
    protected $guarded = ['id'];
    public $timestamps = false;
}
