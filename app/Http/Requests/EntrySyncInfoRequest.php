<?php

namespace App\Http\Requests;

use Common\Core\BaseFormRequest;

class EntrySyncInfoRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'entryIds' => 'required|array',
            'entryIds.*' => 'required|int',
        ];
    }
}

