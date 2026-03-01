<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Http\Resources\UserDetailResource;
use App\Services\AuthService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class AuthController extends Controller
{
    public function __construct(
        protected AuthService $authService,
    ) {}

    /**
     * Register a new user.
     *
     * POST /api/v1/auth/register
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $result = $this->authService->register($request->validated(), $request);

        $data = [
            'user' => new UserDetailResource($result['user']),
        ];

        if ($result['token']) {
            $data['token'] = $result['token'];
            $data['token_type'] = $result['token_type'];
        }

        return ApiResponse::created($data, __('تم إنشاء الحساب بنجاح'));
    }

    /**
     * Login user.
     *
     * POST /api/v1/auth/login
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $result = $this->authService->login($request->validated(), $request);

        if (! $result) {
            return ApiResponse::unauthorized(__('بيانات الدخول غير صحيحة'));
        }

        if (isset($result['error']) && $result['error'] === 'account_disabled') {
            return ApiResponse::error(__('تم تعطيل هذا الحساب. يرجى التواصل مع الإدارة.'), 403);
        }

        $data = [
            'user' => new UserDetailResource($result['user']),
        ];

        if ($result['token']) {
            $data['token'] = $result['token'];
            $data['token_type'] = $result['token_type'];
        }

        return ApiResponse::success($data, __('تم تسجيل الدخول بنجاح'));
    }

    /**
     * Logout user.
     *
     * POST /api/v1/auth/logout
     */
    public function logout(Request $request): JsonResponse
    {
        $this->authService->logout($request->user(), $request);

        return ApiResponse::success(message: __('تم تسجيل الخروج بنجاح'));
    }

    /**
     * Get authenticated user.
     *
     * GET /api/v1/auth/me
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user()->load(['roles', 'loginSessions' => fn ($q) => $q->limit(5)]);

        return ApiResponse::success(
            new UserDetailResource($user),
        );
    }

    /**
     * Send password reset link.
     *
     * POST /api/v1/auth/forgot-password
     */
    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse
    {
        $status = $this->authService->sendResetLink($request->email);

        if ($status === Password::RESET_LINK_SENT) {
            return ApiResponse::success(message: __('تم إرسال رابط إعادة تعيين كلمة المرور'));
        }

        return ApiResponse::error(__('حدث خطأ أثناء إرسال رابط إعادة التعيين'), 422);
    }

    /**
     * Reset password.
     *
     * POST /api/v1/auth/reset-password
     */
    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        $status = $this->authService->resetPassword($request->validated());

        if ($status === Password::PASSWORD_RESET) {
            return ApiResponse::success(message: __('تم إعادة تعيين كلمة المرور بنجاح'));
        }

        return ApiResponse::error(__('فشل إعادة تعيين كلمة المرور. يرجى التحقق من البيانات.'), 422);
    }
}
