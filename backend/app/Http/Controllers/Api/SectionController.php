<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Course\ReorderSectionsRequest;
use App\Http\Requests\Course\StoreSectionRequest;
use App\Http\Requests\Course\UpdateSectionRequest;
use App\Http\Resources\CourseSectionResource;
use App\Models\Course;
use App\Models\CourseSection;
use App\Services\SectionService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class SectionController extends Controller
{
    public function __construct(
        protected SectionService $sectionService,
    ) {}

    /**
     * List sections for a course.
     *
     * GET /api/v1/courses/{course}/sections
     */
    public function index(Course $course): JsonResponse
    {
        $this->authorize('view', $course);

        $sections = $this->sectionService->getByCourse($course);

        return ApiResponse::success(
            CourseSectionResource::collection($sections),
            __('أقسام المقرر')
        );
    }

    /**
     * Create a section.
     *
     * POST /api/v1/courses/{course}/sections
     */
    public function store(StoreSectionRequest $request, Course $course): JsonResponse
    {
        $this->authorize('manageSections', $course);

        $section = $this->sectionService->create($course, $request->validated());

        return ApiResponse::created(
            new CourseSectionResource($section),
            __('تم إنشاء القسم بنجاح')
        );
    }

    /**
     * Update a section.
     *
     * PUT /api/v1/sections/{section}
     */
    public function update(UpdateSectionRequest $request, CourseSection $section): JsonResponse
    {
        $this->authorize('manageSections', $section->course);

        $section = $this->sectionService->update($section, $request->validated());

        return ApiResponse::success(
            new CourseSectionResource($section),
            __('تم تحديث القسم بنجاح')
        );
    }

    /**
     * Delete a section.
     *
     * DELETE /api/v1/sections/{section}
     */
    public function destroy(CourseSection $section): JsonResponse
    {
        $this->authorize('manageSections', $section->course);

        $this->sectionService->delete($section);

        return ApiResponse::success(null, __('تم حذف القسم بنجاح'));
    }

    /**
     * Reorder sections.
     *
     * PUT /api/v1/courses/{course}/sections/reorder
     */
    public function reorder(ReorderSectionsRequest $request, Course $course): JsonResponse
    {
        $this->authorize('manageSections', $course);

        $this->sectionService->reorder($course, $request->input('order'));

        return ApiResponse::success(null, __('تم إعادة ترتيب الأقسام بنجاح'));
    }
}
