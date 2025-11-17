<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Common\Core\BaseController;

class UserStorageController extends BaseController
{
    public function update(User $user)
    {
        $this->authorize('update', $user);

        $data = request()->validate([
            'available_space' => 'nullable|numeric|min:0',
        ]);

        $user->available_space = $data['available_space'] ?? null;
        $user->save();

        return $this->success(['user' => $user]);
    }
}

