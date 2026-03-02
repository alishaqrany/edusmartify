<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class CategoryService
{
    /**
     * Get hierarchical list of categories.
     */
    public function getTree(bool $activeOnly = true): Collection
    {
        $query = Category::root()->ordered()->with('children.children');

        if ($activeOnly) {
            $query->active();
        }

        return $query->get();
    }

    /**
     * Get flat list of categories for dropdowns.
     */
    public function getFlat(bool $activeOnly = true): Collection
    {
        $query = Category::ordered();

        if ($activeOnly) {
            $query->active();
        }

        return $query->get();
    }

    /**
     * Create a new category.
     */
    public function create(array $data): Category
    {
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        return Category::create($data);
    }

    /**
     * Update a category.
     */
    public function update(Category $category, array $data): Category
    {
        if (isset($data['name']) && empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
            // Ensure uniqueness (skip self)
            $originalSlug = $data['slug'];
            $counter = 1;
            while (Category::where('slug', $data['slug'])->where('id', '!=', $category->id)->exists()) {
                $data['slug'] = "{$originalSlug}-{$counter}";
                $counter++;
            }
        }

        $category->update($data);

        return $category->fresh();
    }

    /**
     * Delete a category (moves children to parent).
     */
    public function delete(Category $category): bool
    {
        // Move children to parent category
        Category::where('parent_id', $category->id)
            ->update(['parent_id' => $category->parent_id]);

        return $category->delete();
    }

    /**
     * Reorder categories.
     */
    public function reorder(array $orderedIds): void
    {
        foreach ($orderedIds as $index => $id) {
            Category::where('id', $id)->update(['sort_order' => $index]);
        }
    }
}
