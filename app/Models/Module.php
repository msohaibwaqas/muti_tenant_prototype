<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;

class Module extends Model
{
    use HasFactory, Loggable;

    protected $table = 'modules';
    protected $guarded = ['id'];
    public $timestamps = false;
}
