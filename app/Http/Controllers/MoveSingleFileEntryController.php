<?php

namespace App\Http\Controllers;

use App\Http\Requests\MoveSingleEntryRequest;
use App\Services\Entries\SetPermissionsOnEntry;

class MoveSingleFileEntryController extends MoveFileEntriesController
{
    public function move(MoveSingleEntryRequest $request, SetPermissionsOnEntry $setPermissions)
    {
        return parent::move($request, $setPermissions);
    }
}

