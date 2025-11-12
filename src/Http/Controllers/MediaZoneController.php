<?php

namespace OKamal\LaravelMediaZone\Http\Controllers;

use OKamal\LaravelMediaZone\Http\Requests\StoreMediaRequest;
use OKamal\LaravelMediaZone\Http\Resources\MediaResource;
use OKamal\LaravelMediaZone\Models\Media;
use OKamal\LaravelMediaZone\Services\MediaZoneService;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;

class MediaZoneController extends Controller
{
    public function __construct(
        protected MediaZoneService $mediaZoneService
    )
    {
    }

    /**
     * Store a newly created media in storage.
     */
    public function store(StoreMediaRequest $request): MediaResource
    {
        $file = $request->file($request->zone);
        $zone = $request->zone;
        $model = $request->model;

        // Get model-specific validation if configured
        if (class_exists($model)) {
            $modelInstance = new $model();

            if (method_exists($modelInstance, 'getZoneValidationRules')) {
                $rules = $modelInstance->getZoneValidationRules($zone);
                $request->validate($rules);
            }
        }

        $fileName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $fileExtension = $file->getClientOriginalExtension();
        $fileFullName = str($fileName)->slug() . '-' . time() . '.' . $fileExtension;

        $tempPath = config('media-zone.temp_path');
        $filePath = Storage::disk(config('media-zone.disk'))
            ->putFileAs($tempPath, $file, $fileFullName);

        $media = Media::create([
            'name' => $fileFullName,
            'mime_type' => $file->getClientMimeType(),
            'size' => $file->getSize(),
            'storage_path' => $filePath,
            'zone' => $zone,
        ]);

        return new MediaResource($media);
    }

    /**
     * Remove the specified media from storage.
     */
    public function destroy(Media $media): void
    {
        $media->delete();
    }
}