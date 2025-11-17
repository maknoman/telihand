<?php

namespace App\Http\Requests;

use Common\Core\BaseFormRequest;

class StarEntriesRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'entryIds' => 'required|array|exists:file_entries,id',
        ];
    }
}

