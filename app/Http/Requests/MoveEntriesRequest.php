<?php

namespace App\Http\Requests;

use Common\Core\BaseFormRequest;

class MoveEntriesRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'entryIds' => 'required|array',
            'entryIds.*' => 'required|integer',
            'destinationId' => 'nullable|integer|exists:file_entries,id',
        ];
    }
}

