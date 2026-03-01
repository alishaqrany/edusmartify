<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * Automatically generates a UUID for models.
 * The UUID is used in API responses instead of auto-increment IDs.
 *
 * Usage: Add `use HasUuid;` trait to your model.
 * Requires a `uuid` column in the migration.
 */
trait HasUuid
{
    /**
     * Boot the trait.
     */
    protected static function bootHasUuid(): void
    {
        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    /**
     * Get the route key for the model (use UUID for route model binding).
     */
    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    /**
     * Scope to find by UUID.
     */
    public function scopeByUuid($query, string $uuid)
    {
        return $query->where('uuid', $uuid);
    }
}
