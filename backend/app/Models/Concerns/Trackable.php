<?php

namespace App\Models\Concerns;

use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * Automatically tracks model changes using Spatie Activity Log.
 *
 * Usage: Add `use Trackable;` trait to your model.
 */
trait Trackable
{
    use LogsActivity;

    /**
     * Configure activity log options.
     * Override in your model to customize.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn (string $eventName) => "{$eventName} " . class_basename(static::class));
    }
}
