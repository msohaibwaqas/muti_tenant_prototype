<?php

namespace Modules\POS\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;
use App\Traits\HasLocalUuid;

class CustomerPayment extends Model
{
    use HasFactory, Loggable, HasLocalUuid;

    protected $table = 'customer_payments';
    protected $guarded = ['id'];
    public $timestamps = false;
}
