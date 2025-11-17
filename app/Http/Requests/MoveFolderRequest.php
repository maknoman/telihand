<?php

namespace App\Http\Requests;

use Common\Core\BaseFormRequest;

class MoveFolderRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'destinationId' => 'nullable|integer|exists:file_entries,id',
        ];
    }
}

