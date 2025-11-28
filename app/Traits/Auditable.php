<?php

namespace App\Traits;

use App\Models\Audit;
use Illuminate\Support\Facades\Auth;

trait Auditable
{
    /**
     * Boot the auditable trait for a model.
     */
    public static function bootAuditable()
    {
        // Log creation
        static::created(function ($model) {
            $model->audit('created');
        });

        // Log updates
        static::updated(function ($model) {
            $model->audit('updated');
        });

        // Log deletions
        static::deleted(function ($model) {
            $model->audit('deleted');
        });
    }

    /**
     * Create an audit log entry.
     */
    public function audit(string $event)
    {
        $oldValues = null;
        $newValues = null;

        if ($event === 'updated') {
            // Get original values before update
            $oldValues = $this->getOriginal();
            // Get new values after update
            $newValues = $this->getAttributes();
            
            // Remove timestamps and id from comparison
            unset($oldValues['created_at'], $oldValues['updated_at']);
            unset($newValues['created_at'], $newValues['updated_at']);
        } elseif ($event === 'created') {
            $newValues = $this->getAttributes();
        } elseif ($event === 'deleted') {
            $oldValues = $this->getOriginal();
        }

        Audit::create([
            'auditable_type' => get_class($this),
            'auditable_id' => $this->id,
            'event' => $event,
            'user_id' => Auth::id(),
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'url' => request()->fullUrl(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /**
     * Get all audit logs for this model.
     */
    public function audits()
    {
        return $this->morphMany(Audit::class, 'auditable')->latest();
    }
}
