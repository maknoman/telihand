<?php

namespace App\Http\Requests;

use Common\Core\BaseFormRequest;

class StoreFcmTokenRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'token' => 'required|string',
            'deviceId' => 'required|string',
        ];
    }
}

