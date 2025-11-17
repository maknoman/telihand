<?php

namespace App\Http\Requests;

use Common\Core\BaseFormRequest;

class UpdateProfileRequest extends BaseFormRequest
{
    public function rules(): array
    {
        $userId = $this->user()?->id ?? '';
        return [
            'email' => "sometimes|email|min:3|max:255|unique:users,email,$userId",
            'first_name' => 'sometimes|string|min:2|max:255|nullable|regex:/^[\pL\s\-]+$/u',
            'last_name' => 'sometimes|string|min:2|max:255|nullable|regex:/^[\pL\s\-]+$/u',
            'country' => 'sometimes|nullable|string|max:255',
            'language' => 'sometimes|nullable|string|max:255',
            'timezone' => 'sometimes|nullable|string|max:255',
        ];
    }
}

