<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\LinkChildRequest;
use App\Http\Resources\UserResource;
use App\Services\ParentService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ParentController extends Controller
{
    public function __construct(
        protected ParentService $parentService,
    ) {}

    /**
     * Get children linked to authenticated parent.
     *
     * GET /api/v1/parents/children
     */
    public function children(Request $request): JsonResponse
    {
        $children = $this->parentService->getChildren($request->user());

        return ApiResponse::success(
            UserResource::collection($children),
            __('أبناء ولي الأمر')
        );
    }

    /**
     * Link a student to authenticated parent.
     *
     * POST /api/v1/parents/link
     */
    public function link(LinkChildRequest $request): JsonResponse
    {
        try {
            $record = $this->parentService->linkChild(
                $request->user(),
                $request->student_email,
                $request->input('relationship', 'guardian')
            );

            return ApiResponse::created(
                $record,
                __('تم إرسال طلب ربط الطالب. ينتظر الموافقة.')
            );
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return ApiResponse::notFound(__('لم يتم العثور على طالب بهذا البريد الإلكتروني'));
        }
    }

    /**
     * Unlink a student.
     *
     * DELETE /api/v1/parents/children/{studentId}
     */
    public function unlink(Request $request, int $studentId): JsonResponse
    {
        $removed = $this->parentService->unlinkChild($request->user(), $studentId);

        if (! $removed) {
            return ApiResponse::notFound(__('لم يتم العثور على الربط'));
        }

        return ApiResponse::success(message: __('تم إلغاء ربط الطالب بنجاح'));
    }
}
