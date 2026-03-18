<?php

namespace Modules\Specialized\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;

class JewelryItem extends Model
{
    use HasFactory, Loggable;

    protected $table = 'jewelry_items';
    protected $guarded = ['id'];
    public $timestamps = false;
}
