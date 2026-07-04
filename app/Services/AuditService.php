<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

/**
 * AuditService — centralized audit trail recorder.
 * Call log() after any create/update/delete operation.
 */
class AuditService
{
    /**
     * Record an audit event.
     *
     * @param  string  $action      'created' | 'updated' | 'deleted'
     * @param  Model   $model       The Eloquent model that was affected
     * @param  array   $oldValues   Values before the change (empty for creates)
     * @param  array   $newValues   Values after the change (empty for deletes)
     */
    public function log(
        string $action,
        Model $model,
        array $oldValues = [],
        array $newValues = []
    ): void {
        if (! Auth::check()) {
            return;
        }

        AuditLog::create([
            'user_id'    => Auth::id(),
            'action'     => $action,
            'model_type' => class_basename($model),
            'model_id'   => $model->getKey(),
            'old_values' => $oldValues ?: null,
            'new_values' => $newValues ?: null,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    /**
     * Convenience: log a create.
     */
    public function logCreate(Model $model): void
    {
        $this->log('created', $model, [], $model->toArray());
    }

    /**
     * Convenience: log an update.
     */
    public function logUpdate(Model $model, array $originalValues): void
    {
        $this->log('updated', $model, $originalValues, $model->toArray());
    }

    /**
     * Convenience: log a delete.
     */
    public function logDelete(Model $model): void
    {
        $this->log('deleted', $model, $model->toArray(), []);
    }
}
