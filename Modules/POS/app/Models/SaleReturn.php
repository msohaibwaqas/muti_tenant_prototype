<?php

namespace Modules\POS\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;
use App\Traits\HasLocalUuid;

class SaleReturn extends Model
{
    use HasFactory, Loggable, HasLocalUuid;

    protected $table = 'sale_returns';
    protected $guarded = ['id'];
    public $timestamps = false;
}
