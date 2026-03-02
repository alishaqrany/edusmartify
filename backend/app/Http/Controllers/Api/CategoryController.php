<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Services\CategoryService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    public function __construct(
        protected CategoryService $categoryService,
    ) {}

    /**
     * Get hierarchical categories.
     *
     * GET /api/v1/categories
     */
    public function index(): JsonResponse
    {
        $categories = $this->categoryService->getTree();

        return ApiResponse::success(
            CategoryResource::collection($categories),
            __('قائمة التصنيفات')
        );
    }

    /**
     * Create a category.
     *
     * POST /api/v1/categories
     */
    public function store(StoreCategoryRequest $request): JsonResponse
    {
        $category = $this->categoryService->create($request->validated());

        return ApiResponse::created(
            new CategoryResource($category),
            __('تم إنشاء التصنيف بنجاح')
        );
    }

    /**
     * Show a category.
     *
     * GET /api/v1/categories/{id}
     */
    public function show(Category $category): JsonResponse
    {
        $category->load(['children', 'parent']);

        return ApiResponse::success(
            new CategoryResource($category),
        );
    }

    /**
     * Update a category.
     *
     * PUT /api/v1/categories/{id}
     */
    public function update(UpdateCategoryRequest $request, Category $category): JsonResponse
    {
        $category = $this->categoryService->update($category, $request->validated());

        return ApiResponse::success(
            new CategoryResource($category),
            __('تم تحديث التصنيف بنجاح')
        );
    }

    /**
     * Delete a category.
     *
     * DELETE /api/v1/categories/{id}
     */
    public function destroy(Category $category): JsonResponse
    {
        $this->categoryService->delete($category);

        return ApiResponse::success(null, __('تم حذف التصنيف بنجاح'));
    }
}
