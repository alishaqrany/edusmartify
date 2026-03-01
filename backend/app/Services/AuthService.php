<?php

namespace App\Services;

use App\Enums\DeviceType;
use App\Models\LoginSession;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AuthService
{
    /**
     * Register a new user.
     */
    public function register(array $data, Request $request): array
    {
        $user = User::create([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => $data['password'],
            'locale' => $data['locale'] ?? 'ar',
            'timezone' => $data['timezone'] ?? 'Asia/Riyadh',
        ]);

        // Assign role
        $role = $data['role'] ?? 'student';
        $user->assignRole($role);

        // Create login session
        $this->recordLoginSession($user, $request, true);

        // Update last login info
        $user->update([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ]);

        // Determine token type based on request source
        $tokenResult = $this->createAuthResponse($user, $request);

        return [
            'user' => $user->load('roles'),
            'token' => $tokenResult['token'] ?? null,
            'token_type' => $tokenResult['token_type'] ?? null,
        ];
    }

    /**
     * Authenticate a user.
     */
    public function login(array $credentials, Request $request): ?array
    {
        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            // Record failed login attempt
            if ($user) {
                $this->recordLoginSession($user, $request, false);
            }
            return null;
        }

        if (! $user->is_active) {
            return ['error' => 'account_disabled'];
        }

        // Record successful login
        $this->recordLoginSession($user, $request, true);

        // Update last login info
        $user->update([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ]);

        $tokenResult = $this->createAuthResponse($user, $request);

        return [
            'user' => $user->load('roles'),
            'token' => $tokenResult['token'] ?? null,
            'token_type' => $tokenResult['token_type'] ?? null,
        ];
    }

    /**
     * Logout user.
     */
    public function logout(User $user, Request $request): void
    {
        // If token-based (mobile), revoke current token
        if ($user->currentAccessToken()) {
            $user->currentAccessToken()->delete();
        }

        // Mark login session as logged out
        LoginSession::where('user_id', $user->id)
            ->whereNull('logged_out_at')
            ->where('ip_address', $request->ip())
            ->latest('logged_in_at')
            ->first()
            ?->update(['logged_out_at' => now()]);
    }

    /**
     * Send password reset link.
     */
    public function sendResetLink(string $email): string
    {
        return Password::sendResetLink(['email' => $email]);
    }

    /**
     * Reset user password.
     */
    public function resetPassword(array $data): string
    {
        return Password::reset(
            [
                'email' => $data['email'],
                'password' => $data['password'],
                'password_confirmation' => $data['password_confirmation'],
                'token' => $data['token'],
            ],
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => $password,
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );
    }

    /**
     * Record a login session.
     */
    protected function recordLoginSession(User $user, Request $request, bool $successful): LoginSession
    {
        return LoginSession::create([
            'user_id' => $user->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'device_type' => DeviceType::fromUserAgent($request->userAgent())->value,
            'logged_in_at' => now(),
            'is_successful' => $successful,
        ]);
    }

    /**
     * Create authentication response (token for mobile, session for SPA).
     */
    protected function createAuthResponse(User $user, Request $request): array
    {
        // Check if request comes from mobile app
        $isMobile = $this->isMobileRequest($request);

        if ($isMobile) {
            $deviceName = $request->input('device_name', 'mobile');
            $token = $user->createToken($deviceName)->plainTextToken;

            return [
                'token' => $token,
                'token_type' => 'Bearer',
            ];
        }

        // SPA: use cookie-based authentication
        Auth::login($user);

        return [
            'token' => null,
            'token_type' => 'cookie',
        ];
    }

    /**
     * Determine if the request is from a mobile app.
     */
    protected function isMobileRequest(Request $request): bool
    {
        return $request->hasHeader('X-Mobile-App')
            || $request->input('device_name')
            || str_contains($request->header('User-Agent', ''), 'EduSmartify-Mobile');
    }
}
