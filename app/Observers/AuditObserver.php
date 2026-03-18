<?php

namespace App\Observers;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditObserver
{
    public function created(Model $model)
    {
        $this->logActivity($model, 'Created', null, $model->getAttributes());
    }

    public function updated(Model $model)
    {
        $oldValues = array_intersect_key($model->getOriginal(), $model->getDirty());
        $newValues = $model->getDirty();

        $this->logActivity($model, 'Updated', $oldValues, $newValues);
    }

    public function deleted(Model $model)
    {
        $this->logActivity($model, 'Deleted', $model->getAttributes(), null);
    }

    protected function logActivity(Model $model, $action, $oldValues, $newValues)
    {
        // Skip logging for activity_logs itself to prevent recursion
        if ($model instanceof ActivityLog) return;

        // Skip sensitive fields
        $blocked = ['password', 'remember_token'];
        if ($oldValues) $oldValues = array_diff_key($oldValues, array_flip($blocked));
        if ($newValues) $newValues = array_diff_key($newValues, array_flip($blocked));

        ActivityLog::create([
            'business_id' => $model->business_id ?? (Auth::check() ? Auth::user()->business_id : null),
            'user_id'     => Auth::id(),
            'action'       => $action . ' ' . class_basename($model),
            'old_values'   => $oldValues,
            'new_values'   => $newValues,
        ]);
    }
}
