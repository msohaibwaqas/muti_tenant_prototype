<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait HasLocalUuid
{
    protected static function bootHasLocalUuid()
    {
        static::creating(function ($model) {
            if (empty($model->local_uuid)) {
                $model->local_uuid = (string) Str::uuid();
            }
        });
    }
}
