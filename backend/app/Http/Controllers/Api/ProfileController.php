<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\ChangePasswordRequest;
use App\Http\Requests\User\UpdateProfileRequest;
use App\Http\Requests\User\UploadAvatarRequest;
use App\Http\Resources\UserDetailResource;
use App\Services\UserService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function __construct(
        protected UserService $userService,
    ) {}

    /**
     * Update the authenticated user's profile.
     *
     * PUT /api/v1/profile
     */
    public function update(UpdateProfileRequest $request): JsonResponse
    {
        $user = $this->userService->updateProfile(
            $request->user(),
            $request->validated()
        );

        return ApiResponse::success(
            new UserDetailResource($user->load('roles')),
            __('تم تحديث الملف الشخصي بنجاح')
        );
    }

    /**
     * Change password.
     *
     * PUT /api/v1/profile/password
     */
    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        $this->userService->changePassword(
            $request->user(),
            $request->validated()['password']
        );

        return ApiResponse::success(message: __('تم تغيير كلمة المرور بنجاح'));
    }

    /**
     * Upload avatar.
     *
     * POST /api/v1/profile/avatar
     */
    public function uploadAvatar(UploadAvatarRequest $request): JsonResponse
    {
        $path = $this->userService->uploadAvatar(
            $request->user(),
            $request->file('avatar')
        );

        return ApiResponse::success([
            'avatar' => asset('storage/' . $path),
        ], __('تم رفع الصورة بنجاح'));
    }
}
