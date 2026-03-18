<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;

class Business extends Model
{
    use HasFactory, Loggable;

    protected $table = 'businesses';
    protected $guarded = ['id'];
}
