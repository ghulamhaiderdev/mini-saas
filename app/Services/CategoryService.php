<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Support\Collection;

class CategoryService
{
    /**
     * Get all categories for the current merchant.
     */
    public function getAllCategories(): Collection
    {
        return Category::all();
    }

    /**
     * Create a new category for the current merchant.
     */
    public function createCategory(array $data): Category
    {
        $merchantId = auth()->user()->merchant_id;

        if (!$merchantId) {
            abort(403, 'Your account is not associated with a merchant.');
        }

        $data['merchant_id'] = $merchantId;

        return Category::create($data);
    }

    /**
     * Update an existing category.
     */
    public function updateCategory(Category $category, array $data): Category
    {
        $category->update($data);
        return $category;
    }

    /**
     * Delete a category.
     */
    public function deleteCategory(Category $category): bool
    {
        return $category->delete();
    }
}
