<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use Common\Auth\Actions\UpdateUser;
use Common\Auth\Controllers\UserAvatarController as CommonUserAvatarController;
use Common\Core\BaseController;
use Illuminate\Support\Facades\Auth;

class UserProfileController extends BaseController
{
    public function show()
    {
        $user = Auth::user();
        $this->authorize('show', $user);
        $user->load(['roles', 'social_profiles']);
        return $this->success(['user' => $user]);
    }

    public function update(UpdateProfileRequest $request)
    {
        $user = Auth::user();
        $this->authorize('update', $user);

        $user = app(UpdateUser::class)->execute($user, $request->validated());

        return $this->success(['user' => $user]);
    }

    public function updateAvatar()
    {
        $user = Auth::user();
        return app(CommonUserAvatarController::class)->store($user);
    }

    public function deleteAvatar()
    {
        $user = Auth::user();
        return app(CommonUserAvatarController::class)->destroy($user);
    }
}

