<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;

class UserRole extends Model
{
    use HasFactory, Loggable;

    protected $table = 'user_roles';
    protected $guarded = ['id'];
    public $timestamps = false;
}
