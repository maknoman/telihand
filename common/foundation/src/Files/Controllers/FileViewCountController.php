<?php namespace Common\Files\Controllers;

use Common\Core\BaseController;
use Common\Files\FileEntry;

class FileViewCountController extends BaseController
{
    public function update(FileEntry $fileEntry)
    {
        $this->authorize('show', $fileEntry);

        if ($fileEntry->isVideo()) {
            $fileEntry->incrementViewCount();
        }

        return $this->success([
            'viewCount' => $fileEntry->view_count ?? 0,
        ]);
    }
}
