<?php

namespace App\Http\Controllers;

use App\Models\FileEntry;
use App\Services\Entries\FetchDriveEntries;
use Common\Core\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FolderEntriesController extends BaseController
{
    public function __construct(
        private Request $request,
        private FileEntry $entry,
    ) {
    }

    public function index(FileEntry $folder)
    {
        if ($folder->type !== 'folder') {
            return $this->error(__('Specified entry is not a folder'));
        }
        $params = $this->request->all();
        $params['userId'] = Auth::id();
        $params['parentIds'] = (string) $folder->id;

        $this->authorize('index', [FileEntry::class, null, $params['userId']]);

        return app(FetchDriveEntries::class)->execute($params);
    }
}
