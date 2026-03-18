<?php

namespace Modules\Education\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;

class FeeInvoiceLine extends Model
{
    use HasFactory, Loggable;

    protected $table = 'fee_invoice_lines';
    protected $guarded = ['id'];
    public $timestamps = false;
}
