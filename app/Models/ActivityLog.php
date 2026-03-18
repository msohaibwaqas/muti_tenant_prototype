<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;

class ActivityLog extends Model
{
    use HasFactory, Loggable;

    protected $table = 'activity_logs';
    protected $guarded = ['id'];
    public $timestamps = false;
    protected $casts = ['old_values' => 'array', 'new_values' => 'array'];
    protected $fillable = ['business_id', 'user_id', 'action', 'old_values', 'new_values'];
}
