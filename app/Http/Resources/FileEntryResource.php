<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FileEntryResource extends JsonResource
{
    public function toArray($request): array
    {
        return parent::toArray($request);
    }
}

