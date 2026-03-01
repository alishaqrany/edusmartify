<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Resources\UserDetailResource;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\UserService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(
        protected UserService $userService,
    ) {}

    /**
     * List users (admin).
     *
     * GET /api/v1/users
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['search', 'role', 'is_active', 'sort_by', 'sort_dir']);
        $perPage = (int) $request->input('per_page', 15);

        $users = $this->userService->list($filters, min($perPage, 100));

        return ApiResponse::paginated(
            UserResource::collection($users),
            __('قائمة المستخدمين')
        );
    }

    /**
     * Create a new user (admin).
     *
     * POST /api/v1/users
     */
    public function store(StoreUserRequest $request): JsonResponse
    {
        $user = $this->userService->create($request->validated());

        return ApiResponse::created(
            new UserDetailResource($user),
            __('تم إنشاء المستخدم بنجاح')
        );
    }

    /**
     * Show a user.
     *
     * GET /api/v1/users/{uuid}
     */
    public function show(User $user): JsonResponse
    {
        $user->load(['roles', 'loginSessions' => fn ($q) => $q->limit(10)]);

        return ApiResponse::success(new UserDetailResource($user));
    }

    /**
     * Update a user (admin).
     *
     * PUT /api/v1/users/{uuid}
     */
    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        $user = $this->userService->update($user, $request->validated());

        return ApiResponse::success(
            new UserDetailResource($user),
            __('تم تحديث المستخدم بنجاح')
        );
    }

    /**
     * Delete a user (admin, soft delete).
     *
     * DELETE /api/v1/users/{uuid}
     */
    public function destroy(User $user): JsonResponse
    {
        $this->userService->delete($user);

        return ApiResponse::success(message: __('تم حذف المستخدم بنجاح'));
    }
}
