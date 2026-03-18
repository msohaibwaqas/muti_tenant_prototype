<?php

namespace Modules\Specialized\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;
use App\Traits\TenantScoped;

class MedicineItemDetail extends Model
{
    use HasFactory, Loggable, TenantScoped;

    protected $table = 'medicine_item_details';
    protected $guarded = ['id'];
    public $timestamps = false;
}
