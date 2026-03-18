<?php

namespace Modules\Education\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;
use App\Traits\HasLocalUuid;

class FeeInvoice extends Model
{
    use HasFactory, Loggable, HasLocalUuid;

    protected $table = 'fee_invoices';
    protected $guarded = ['id'];
    public $timestamps = false;
}
