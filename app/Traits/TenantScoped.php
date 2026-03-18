<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait TenantScoped
{
    protected static function bootTenantScoped()
    {
        static::addGlobalScope('business_id', function (Builder $builder) {
            if (auth()->hasUser() && auth()->user()->business_id) {
                // Ignore business_id scope if running from console commands unless explicitly set
                if (!app()->runningInConsole() || app()->bound('tenant_context')) {
                    $builder->where('business_id', auth()->user()->business_id);
                }
            }
        });

        static::creating(function ($model) {
            if (auth()->hasUser() && auth()->user()->business_id && empty($model->business_id)) {
                $model->business_id = auth()->user()->business_id;
            }
        });
    }
}
