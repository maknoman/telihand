<?php

namespace App\Http\Controllers;

use App\Http\Requests\MoveFolderRequest;
use App\Http\Resources\FileEntryResource;
use App\Models\FileEntry;
use App\Services\Entries\SetPermissionsOnEntry;
use Common\Core\BaseController;
use Common\Files\Events\FileEntriesMoved;

class FolderMoveController extends BaseController
{
    public function __construct(
        private FileEntry $entry,
    ) {
    }

    public function move(FileEntry $folder, MoveFolderRequest $request, SetPermissionsOnEntry $setPermissions)
    {
        if ($folder->type !== 'folder') {
            return $this->error(__('Specified entry is not a folder'));
        }
        $destinationId = $request->validated()['destinationId'] ?? null;

        $this->authorize('update', $folder);

        $newParent = $destinationId ? $this->entry->find($destinationId) : null;
        if ($newParent && $newParent->type !== 'folder') {
            return $this->error(__('Destination must be a folder'));
        }

        if ($newParent && !$this->canMoveInto($folder, $newParent)) {
            return $this->error(__('Invalid move destination'));
        }

        $source = $folder->parent_id;
        $oldPath = $folder->path;
        $newPath = $newParent === null ? '' : $newParent->path;
        $lastSegment = last(explode('/', $oldPath));
        $newPath .= "/$lastSegment";

        // update children paths first, then current folder
        $this->entry->updatePaths($oldPath, $newPath);
        $folder->parent_id = $destinationId;
        $folder->path = $newPath;
        $folder->save();

        event(new FileEntriesMoved([$folder->id], $destinationId, $source));

        $folder = $setPermissions->execute($folder);

        return $this->success([
            'entries' => FileEntryResource::collection(collect([$folder])),
            'destination' => $newParent ? new FileEntryResource($newParent) : null,
        ]);
    }

    private function canMoveInto(FileEntry $target, FileEntry $destination): bool
    {
        if (
            $destination->id === $target->parent_id ||
            (!$target->parent_id && !$destination->id)
        ) {
            return false;
        }

        $destinationPath = explode('/', $destination->path ?: '');
        $targetPath = explode('/', $target->path ?: '');

        // destination is already in target
        foreach ($targetPath as $i => $part) {
            if (($destinationPath[$i] ?? null) !== $part) {
                return true;
            }
        }
        return false;
    }
}
