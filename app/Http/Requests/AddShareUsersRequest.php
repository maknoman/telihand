<?php

namespace App\Http\Requests;

use Common\Core\BaseFormRequest;
use Common\Validation\Validators\EmailsAreValid;

class AddShareUsersRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'emails' => ['required', 'min:1', new EmailsAreValid()],
            'permissions' => 'required|array',
        ];
    }
}

