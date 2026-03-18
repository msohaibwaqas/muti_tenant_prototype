<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;
use App\Traits\TenantScoped;

class Branche extends Model
{
    use HasFactory, Loggable, TenantScoped;

    protected $table = 'branches';
    protected $guarded = ['id'];
}
