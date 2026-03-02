<?php

namespace App\Http\Controllers\Api;

use App\Events\EnrollmentApproved;
use App\Events\StudentEnrolled;
use App\Http\Controllers\Controller;
use App\Http\Requests\Course\EnrollRequest;
use App\Http\Resources\EnrollmentResource;
use App\Models\Course;
use App\Models\Enrollment;
use App\Services\EnrollmentService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function __construct(
        protected EnrollmentService $enrollmentService,
    ) {}

    /**
     * Enroll in a course.
     *
     * POST /api/v1/courses/{course}/enroll
     */
    public function enroll(EnrollRequest $request, Course $course): JsonResponse
    {
        $user = $request->user();

        if (! $course->canEnroll($user)) {
            return ApiResponse::error(__('لا يمكن التسجيل في هذا المقرر'), 422);
        }

        try {
            $enrollment = $this->enrollmentService->enroll(
                $course,
                $user,
                $request->input('enrollment_key')
            );

            event(new StudentEnrolled($enrollment));

            $message = $enrollment->isPending()
                ? __('تم إرسال طلب التسجيل، بانتظار الموافقة')
                : __('تم التسجيل في المقرر بنجاح');

            return ApiResponse::created(
                new EnrollmentResource($enrollment->load('course')),
                $message
            );
        } catch (\InvalidArgumentException $e) {
            return ApiResponse::error($e->getMessage(), 422);
        }
    }

    /**
     * Unenroll from a course.
     *
     * POST /api/v1/courses/{course}/unenroll
     */
    public function unenroll(Request $request, Course $course): JsonResponse
    {
        $deleted = $this->enrollmentService->unenroll($course, $request->user());

        if (! $deleted) {
            return ApiResponse::error(__('أنت غير مسجل في هذا المقرر'), 404);
        }

        return ApiResponse::success(null, __('تم إلغاء التسجيل بنجاح'));
    }

    /**
     * Get students in a course.
     *
     * GET /api/v1/courses/{course}/students
     */
    public function students(Request $request, Course $course): JsonResponse
    {
        $this->authorize('manageStudents', $course);

        $filters = $request->only(['status', 'search']);
        $perPage = (int) $request->input('per_page', 15);

        $enrollments = $this->enrollmentService->getStudents($course, $filters, min($perPage, 100));

        return ApiResponse::paginated(
            EnrollmentResource::collection($enrollments),
            __('طلاب المقرر')
        );
    }

    /**
     * Approve a pending enrollment.
     *
     * PUT /api/v1/enrollments/{enrollment}/approve
     */
    public function approve(Enrollment $enrollment): JsonResponse
    {
        $this->authorize('manageStudents', $enrollment->course);

        $enrollment = $this->enrollmentService->approve($enrollment);

        event(new EnrollmentApproved($enrollment));

        return ApiResponse::success(
            new EnrollmentResource($enrollment),
            __('تمت الموافقة على التسجيل')
        );
    }

    /**
     * Reject a pending enrollment.
     *
     * DELETE /api/v1/enrollments/{enrollment}/reject
     */
    public function reject(Enrollment $enrollment): JsonResponse
    {
        $this->authorize('manageStudents', $enrollment->course);

        $this->enrollmentService->reject($enrollment);

        return ApiResponse::success(null, __('تم رفض طلب التسجيل'));
    }
}
