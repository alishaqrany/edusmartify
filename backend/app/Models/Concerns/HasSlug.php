<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * Automatically generates a URL-friendly slug from a source field.
 *
 * Usage: Add `use HasSlug;` trait and optionally override `slugSource()`.
 * Requires a `slug` column in the migration.
 */
trait HasSlug
{
    /**
     * Boot the trait.
     */
    protected static function bootHasSlug(): void
    {
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = $model->generateUniqueSlug();
            }
        });

        static::updating(function ($model) {
            // Regenerate slug if the source field has changed and slug was not manually set
            $sourceField = $model->slugSource();
            if ($model->isDirty($sourceField) && ! $model->isDirty('slug')) {
                $model->slug = $model->generateUniqueSlug();
            }
        });
    }

    /**
     * Generate a unique slug.
     */
    protected function generateUniqueSlug(): string
    {
        $source = $this->{$this->slugSource()};
        $slug = Str::slug($source);

        // If slug is empty (e.g., Arabic text that Str::slug can't handle),
        // use a transliteration or fallback
        if (empty($slug)) {
            $slug = $this->arabicSlug($source);
        }

        // Ensure uniqueness
        $originalSlug = $slug;
        $count = 1;
        while (static::where('slug', $slug)
            ->where('id', '!=', $this->id ?? 0)
            ->exists()
        ) {
            $slug = $originalSlug.'-'.$count;
            $count++;
        }

        return $slug;
    }

    /**
     * Simple Arabic text to slug conversion.
     */
    protected function arabicSlug(string $text): string
    {
        // Replace spaces with hyphens and remove special characters
        $slug = preg_replace('/\s+/', '-', trim($text));
        $slug = preg_replace('/[^\p{L}\p{N}\-]/u', '', $slug);
        $slug = preg_replace('/-+/', '-', $slug);
        $slug = trim($slug, '-');

        // Fallback if still empty
        if (empty($slug)) {
            $slug = 'item-'.Str::random(8);
        }

        return mb_strtolower($slug);
    }

    /**
     * The field to generate the slug from.
     * Override in your model if needed.
     */
    public function slugSource(): string
    {
        return 'title';
    }

    /**
     * Scope to find by slug.
     */
    public function scopeBySlug($query, string $slug)
    {
        return $query->where('slug', $slug);
    }
}
