<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;
use App\Traits\TenantScoped;

class BusinessModule extends Model
{
    use HasFactory, Loggable, TenantScoped;

    protected $table = 'business_modules';
    protected $guarded = ['id'];
}
