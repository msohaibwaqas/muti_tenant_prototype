<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;

class Plan extends Model
{
    use HasFactory, Loggable;

    protected $table = 'plans';
    protected $guarded = ['id'];
}
