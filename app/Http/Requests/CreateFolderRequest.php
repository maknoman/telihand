<?php

namespace App\Http\Requests;

use Common\Core\BaseFormRequest;

class CreateFolderRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|min:3',
            'parentId' => 'nullable|integer|exists:file_entries,id',
        ];
    }
}

