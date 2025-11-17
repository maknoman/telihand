<?php

namespace App\Http\Controllers;

use App\Http\Resources\FileEntryResource;
use App\Http\Resources\ShareableLinkResource;
use App\Models\FileEntry;
use App\Models\ShareableLink;
use App\Services\Entries\SetPermissionsOnEntry;
use Common\Core\BaseController;

class EntryShareController extends BaseController
{
    public function show(FileEntry $fileEntry)
    {
        $this->authorize('show', $fileEntry);

        $fileEntry->load('users');
        $fileEntry = app(SetPermissionsOnEntry::class)->execute($fileEntry);

        $link = app(ShareableLink::class)
            ->where('entry_id', $fileEntry->id)
            ->first();

        return $this->success([
            'entry' => new FileEntryResource($fileEntry),
            'link' => $link ? new ShareableLinkResource($link) : null,
        ]);
    }
}

