<?php

namespace App\Http\Controllers;

use Common\Auth\Controllers\MobileAuthController;
use Common\Auth\Controllers\UserController as CommonUserController;
use Common\Core\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use App\Http\Requests\ChangePasswordRequest;

class AuthController extends BaseController
{
    public function register(Request $request)
    {
        return app(MobileAuthController::class)->register($request, app(\Laravel\Fortify\Contracts\CreatesNewUsers::class));
    }

    public function login(Request $request)
    {
        // expects: email/username, password, token_name
        return app(MobileAuthController::class)->login($request);
    }

    public function user()
    {
        $user = Auth::user();
        if (!$user) {
            return $this->error(__('Unauthenticated.'), [], 401);
        }
        // Reuse common show to include relations and tokens when self
        return app(CommonUserController::class)->show($user);
    }

    public function logout(Request $request)
    {
        $user = $request->user();
        if (method_exists($user, 'currentAccessToken') && $user->currentAccessToken()) {
            $user->currentAccessToken()->delete();
        }
        Auth::logout();
        return $this->success();
    }

    public function changePassword(ChangePasswordRequest $request)
    {
        $user = $request->user();
        $data = $request->validated();

        if (!Hash::check($data['current_password'], $user->password)) {
            return $this->error(__('The current password is incorrect.'), [
                'current_password' => __('The current password is incorrect.'),
            ], 422);
        }

        $user->password = Hash::make($data['password']);
        $user->save();

        return $this->success(['user' => $user]);
    }

    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $status = Password::sendResetLink($request->only('email'));
        return $status === Password::RESET_LINK_SENT
            ? $this->success(['status' => __($status)])
            : $this->error(__($status));
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:6',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->password = Hash::make($password);
                $user->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? $this->success(['status' => __($status)])
            : $this->error(__($status));
    }

    public function verifyEmail()
    {
        return app(MobileAuthController::class)->sendEmailVerificationNotification();
    }
}

