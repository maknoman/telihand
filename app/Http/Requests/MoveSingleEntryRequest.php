<?php

namespace App\Http\Requests;

use Common\Core\BaseFormRequest;

class MoveSingleEntryRequest extends MoveEntriesRequest
{
    protected function prepareForValidation(): void
    {
        $fileEntry = $this->route('fileEntry');
        if ($fileEntry && !$this->has('entryIds')) {
            $this->merge(['entryIds' => [$fileEntry->id]]);
        }
    }
}

