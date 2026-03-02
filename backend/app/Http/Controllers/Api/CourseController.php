<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Course\StoreCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;
use App\Http\Resources\CourseDetailResource;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use App\Services\CourseService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function __construct(
        protected CourseService $courseService,
    ) {}

    /**
     * List courses.
     *
     * GET /api/v1/courses
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only([
            'search', 'status', 'category_id', 'teacher_id',
            'enrollment_type', 'sort_by', 'sort_dir',
        ]);

        $user = $request->user();

        // Non-admin/teacher users only see published courses
        if (! $user->can('courses.view') && ! $user->isTeacher()) {
            $filters['published_only'] = true;
        }

        // Teachers see their own courses by default
        if ($user->isTeacher() && ! $user->can('courses.view')) {
            $filters['teacher_id'] = $user->id;
        }

        $perPage = (int) $request->input('per_page', 15);
        $courses = $this->courseService->list($filters, min($perPage, 100));

        return ApiResponse::paginated(
            CourseResource::collection($courses),
            __('قائمة المقررات')
        );
    }

    /**
     * Create a course.
     *
     * POST /api/v1/courses
     */
    public function store(StoreCourseRequest $request): JsonResponse
    {
        $this->authorize('create', Course::class);

        $data = $request->validated();

        // Handle file uploads
        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('courses/thumbnails', 'public');
        }
        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('courses/covers', 'public');
        }

        $course = $this->courseService->create($data, $request->user());

        return ApiResponse::created(
            new CourseDetailResource($course),
            __('تم إنشاء المقرر بنجاح')
        );
    }

    /**
     * Show course details.
     *
     * GET /api/v1/courses/{uuid}
     */
    public function show(Course $course): JsonResponse
    {
        $this->authorize('view', $course);

        $course->load(['category', 'creator', 'teachers', 'sections']);

        return ApiResponse::success(
            new CourseDetailResource($course),
        );
    }

    /**
     * Update a course.
     *
     * PUT /api/v1/courses/{uuid}
     */
    public function update(UpdateCourseRequest $request, Course $course): JsonResponse
    {
        $this->authorize('update', $course);

        $data = $request->validated();

        $course = $this->courseService->update($course, $data);

        return ApiResponse::success(
            new CourseDetailResource($course),
            __('تم تحديث المقرر بنجاح')
        );
    }

    /**
     * Delete a course (soft).
     *
     * DELETE /api/v1/courses/{uuid}
     */
    public function destroy(Course $course): JsonResponse
    {
        $this->authorize('delete', $course);

        $this->courseService->delete($course);

        return ApiResponse::success(null, __('تم حذف المقرر بنجاح'));
    }

    /**
     * Duplicate a course.
     *
     * POST /api/v1/courses/{uuid}/duplicate
     */
    public function duplicate(Course $course, Request $request): JsonResponse
    {
        $this->authorize('duplicate', $course);

        $newCourse = $this->courseService->duplicate($course, $request->user());

        return ApiResponse::created(
            new CourseDetailResource($newCourse),
            __('تم نسخ المقرر بنجاح')
        );
    }

    /**
     * Get my enrolled courses.
     *
     * GET /api/v1/my/courses
     */
    public function myCourses(Request $request): JsonResponse
    {
        $perPage = (int) $request->input('per_page', 15);
        $courses = $this->courseService->myCourses($request->user(), min($perPage, 100));

        return ApiResponse::paginated(
            CourseResource::collection($courses),
            __('مقرراتي')
        );
    }
}
