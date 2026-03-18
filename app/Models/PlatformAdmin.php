<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;

class PlatformAdmin extends Model
{
    use HasFactory, Loggable;

    protected $table = 'platform_admins';
    protected $guarded = ['id'];
}
