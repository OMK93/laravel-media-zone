<?php

namespace OKamal\LaravelMediaZone\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'mime_type' => $this->mime_type,
            'size' => $this->size,
            'human_size' => $this->human_size,
            'zone' => $this->zone,
            'url' => $this->url,
            'storage_path' => $this->storage_path,
            'is_image' => $this->isImage(),
            'is_video' => $this->isVideo(),
            'is_document' => $this->isDocument(),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}