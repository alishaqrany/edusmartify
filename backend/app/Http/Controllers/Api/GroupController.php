<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Course\StoreGroupRequest;
use App\Http\Resources\CourseGroupResource;
use App\Models\Course;
use App\Models\CourseGroup;
use App\Services\GroupService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function __construct(
        protected GroupService $groupService,
    ) {}

    /**
     * List groups for a course.
     *
     * GET /api/v1/courses/{course}/groups
     */
    public function index(Course $course): JsonResponse
    {
        $this->authorize('manageGroups', $course);

        $groups = $this->groupService->getByCourse($course);

        return ApiResponse::success(
            CourseGroupResource::collection($groups),
            __('مجموعات المقرر')
        );
    }

    /**
     * Create a group.
     *
     * POST /api/v1/courses/{course}/groups
     */
    public function store(StoreGroupRequest $request, Course $course): JsonResponse
    {
        $this->authorize('manageGroups', $course);

        $group = $this->groupService->create($course, $request->validated());

        // Sync members if provided
        if ($request->has('member_ids')) {
            $this->groupService->syncMembers($group, $request->input('member_ids'));
        }

        return ApiResponse::created(
            new CourseGroupResource($group->load('members')),
            __('تم إنشاء المجموعة بنجاح')
        );
    }

    /**
     * Update a group.
     *
     * PUT /api/v1/groups/{group}
     */
    public function update(Request $request, CourseGroup $group): JsonResponse
    {
        $this->authorize('manageGroups', $group->course);

        $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'member_ids' => ['nullable', 'array'],
            'member_ids.*' => ['integer', 'exists:users,id'],
        ]);

        $group = $this->groupService->update($group, $request->only(['name', 'description']));

        if ($request->has('member_ids')) {
            $this->groupService->syncMembers($group, $request->input('member_ids'));
        }

        return ApiResponse::success(
            new CourseGroupResource($group->load('members')),
            __('تم تحديث المجموعة بنجاح')
        );
    }

    /**
     * Delete a group.
     *
     * DELETE /api/v1/groups/{group}
     */
    public function destroy(CourseGroup $group): JsonResponse
    {
        $this->authorize('manageGroups', $group->course);

        $this->groupService->delete($group);

        return ApiResponse::success(null, __('تم حذف المجموعة بنجاح'));
    }
}
