<?php

namespace Modules\Purchasing\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;
use App\Traits\HasLocalUuid;

class SupplierPayment extends Model
{
    use HasFactory, Loggable, HasLocalUuid;

    protected $table = 'supplier_payments';
    protected $guarded = ['id'];
    public $timestamps = false;
}
