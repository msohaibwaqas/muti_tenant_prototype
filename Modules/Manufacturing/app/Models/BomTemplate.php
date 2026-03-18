<?php

namespace Modules\Manufacturing\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;
use App\Traits\TenantScoped;

class BomTemplate extends Model
{
    use HasFactory, Loggable, TenantScoped;

    protected $table = 'bom_templates';
    protected $guarded = ['id'];
    public $timestamps = false;

    public function components()
    {
        return $this->hasMany(\Modules\Manufacturing\app\Models\BomComponent::class, 'bom_id');
    }
}
