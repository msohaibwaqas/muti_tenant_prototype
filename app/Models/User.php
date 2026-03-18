<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;
use App\Traits\Loggable;
use App\Traits\TenantScoped;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Loggable, TenantScoped;

    protected $table = 'users';
    protected $guarded = ['id'];
}
