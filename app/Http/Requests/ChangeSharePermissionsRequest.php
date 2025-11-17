<?php

namespace App\Http\Requests;

use Common\Core\BaseFormRequest;

class ChangeSharePermissionsRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'permissions' => 'required|array',
            'userId' => 'required|int',
        ];
    }
}

