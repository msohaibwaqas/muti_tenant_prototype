<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;

class RolePermission extends Model
{
    use HasFactory, Loggable;

    protected $table = 'role_permissions';
    protected $guarded = ['id'];
    public $timestamps = false;
}
