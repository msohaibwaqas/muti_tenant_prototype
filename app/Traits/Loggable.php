<?php

namespace App\Traits;

use App\Observers\AuditObserver;

trait Loggable
{
    public static function bootLoggable()
    {
        static::observe(AuditObserver::class);
    }
}
