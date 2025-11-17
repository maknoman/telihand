<?php

namespace App\Http\Requests;

use Common\Core\BaseFormRequest;

class DuplicateEntriesRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'entryIds' => 'required|array',
            'entryIds.*' => 'required|integer',
            'destinationId' => 'exclude_if:destinationId,0|nullable|integer|exists:file_entries,id',
        ];
    }
}

