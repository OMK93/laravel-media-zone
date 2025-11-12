<?php

namespace OKamal\LaravelMediaZone\Traits;

use OKamal\LaravelMediaZone\Models\Media;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

trait HasMediaZones
{
    /**
     * Boot the HasMediaZones trait for the model.
     */
    public static function bootHasMediaZones(): void
    {
        static::deleted(fn($model) => $model->deleteMedia());
    }

    /**
     * Define the media relationship (many-to-many via pivot).
     */
    public function media(): MorphToMany
    {
        return $this->morphToMany(Media::class, 'mediable', 'mediables')
            ->withPivot('zone')
            ->withTimestamps();
    }

    /**
     * Sync the provided media files with the current model.
     *
     * @param array $files Format: ['zone_name' => [media_id, media_id], ...]
     */
    public function syncMedia(array $files): void
    {
        $mediaCollection = collect($files);
        $allMediaIds = $mediaCollection->values()->flatten()->filter()->toArray();
        $zonesBeingSynced = $mediaCollection->keys()->toArray();

        // Get all media that should be attached
        $mediaToAttach = Media::whereIn('id', $allMediaIds)->get();

        // Remove old media from zones being synced (that aren't in the new list)
        DB::table('mediables')
            ->where('mediable_type', get_class($this))
            ->where('mediable_id', $this->id)
            ->whereIn('zone', $zonesBeingSynced)
            ->whereNotIn('media_id', $allMediaIds)
            ->delete();

        // Process each zone
        foreach ($files as $zone => $mediaIds) {
            $mediaIds = is_array($mediaIds) ? $mediaIds : [$mediaIds];
            $mediaIds = array_filter($mediaIds); // Remove nulls

            foreach ($mediaIds as $mediaId) {
                $media = $mediaToAttach->firstWhere('id', $mediaId);

                if (!$media) {
                    continue;
                }

                // Check if already attached
                $exists = DB::table('mediables')
                    ->where('media_id', $media->id)
                    ->where('mediable_type', get_class($this))
                    ->where('mediable_id', $this->id)
                    ->where('zone', $zone)
                    ->exists();

                if (!$exists) {
                    // Move file from temp to permanent location
                    if (str_contains($media->storage_path, config('media-zone.temp_path'))) {
                        $destinationPath = $this->mediaStorageDirectory($zone) . "/{$media->name}";

                        Storage::disk(config('media-zone.disk'))
                            ->move($media->storage_path, $destinationPath);

                        $media->update(['storage_path' => $destinationPath]);
                    }

                    // Attach media with zone
                    DB::table('mediables')->insert([
                        'media_id' => $media->id,
                        'mediable_type' => get_class($this),
                        'mediable_id' => $this->id,
                        'zone' => $zone,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        // Clean up orphaned temp media
        $this->cleanupOrphanedTempMedia();
    }

    /**
     * Add a single media file to a specific zone.
     */
    public function addMediaToZone(int|Media $media, string $zone): ?Media
    {
        $media = $media instanceof Media ? $media : Media::find($media);

        if (!$media) {
            return null;
        }

        // Check if already attached
        $exists = DB::table('mediables')
            ->where('media_id', $media->id)
            ->where('mediable_type', get_class($this))
            ->where('mediable_id', $this->id)
            ->where('zone', $zone)
            ->exists();

        if ($exists) {
            return $media;
        }

        // Move file from temp if needed
        if (str_contains($media->storage_path, config('media-zone.temp_path'))) {
            $destinationPath = $this->mediaStorageDirectory($zone) . "/{$media->name}";

            Storage::disk(config('media-zone.disk'))
                ->move($media->storage_path, $destinationPath);

            $media->update(['storage_path' => $destinationPath]);
        }

        // Attach media
        DB::table('mediables')->insert([
            'media_id' => $media->id,
            'mediable_type' => get_class($this),
            'mediable_id' => $this->id,
            'zone' => $zone,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $media->fresh();
    }

    /**
     * Get media by zone.
     */
    public function getMediaByZone(string $zone)
    {
        return $this->media()->wherePivot('zone', $zone)->get();
    }

    /**
     * Get first media by zone.
     */
    public function getFirstMediaByZone(string $zone): ?Media
    {
        return $this->media()->wherePivot('zone', $zone)->first();
    }

    /**
     * Get media URL by zone (helper).
     */
    public function getMediaUrl(string $zone): ?string
    {
        return $this->getFirstMediaByZone($zone)?->url;
    }

    /**
     * Check if model has media in a specific zone.
     */
    public function hasMediaInZone(string $zone): bool
    {
        return $this->media()->wherePivot('zone', $zone)->exists();
    }

    /**
     * Clear all media from a specific zone.
     */
    public function clearMediaZone(string $zone): void
    {
        $mediaInZone = $this->getMediaByZone($zone);

        // Detach from this model
        DB::table('mediables')
            ->where('mediable_type', get_class($this))
            ->where('mediable_id', $this->id)
            ->where('zone', $zone)
            ->delete();

        // Delete media files if not used elsewhere
        foreach ($mediaInZone as $media) {
            $stillUsed = DB::table('mediables')
                ->where('media_id', $media->id)
                ->exists();

            if (!$stillUsed) {
                $media->delete();
            }
        }
    }

    /**
     * Replace media in a zone (clear and add new).
     */
    public function replaceMediaInZone(int|array $mediaIds, string $zone): void
    {
        $this->clearMediaZone($zone);

        $mediaIds = is_array($mediaIds) ? $mediaIds : [$mediaIds];

        foreach ($mediaIds as $mediaId) {
            $this->addMediaToZone($mediaId, $zone);
        }
    }

    /**
     * Get the storage directory path for the media zone.
     */
    public function mediaStorageDirectory(?string $zone = null): string
    {
        $basePath = config('media-zone.base_path');
        $tableName = $this->getTable();

        return $zone
            ? "{$basePath}/{$tableName}/" . str($zone)->plural()
            : "{$basePath}/{$tableName}";
    }

    /**
     * Delete all media associated with the model.
     */
    public function deleteMedia(): void
    {
        $allMedia = $this->media;

        // Detach all media
        DB::table('mediables')
            ->where('mediable_type', get_class($this))
            ->where('mediable_id', $this->id)
            ->delete();

        // Delete media files if not used elsewhere
        foreach ($allMedia as $media) {
            $stillUsed = DB::table('mediables')
                ->where('media_id', $media->id)
                ->exists();

            if (!$stillUsed) {
                $media->delete();
            }
        }
    }

    /**
     * Clean up orphaned temporary media for this model.
     */
    protected function cleanupOrphanedTempMedia(): void
    {
        $tempPath = config('media-zone.temp_path');

        Media::where('storage_path', 'like', "{$tempPath}%")
            ->whereDoesntHave('mediables')
            ->where('created_at', '<', now()->subHours(24))
            ->each(fn($media) => $media->delete());
    }

    /**
     * Get the media zone configuration for this model.
     */
    public function getMediaZoneConfig(): ?string
    {
        return config('media-zone.models.' . static::class);
    }

    /**
     * Get validation rules for a specific zone.
     */
    public function getZoneValidationRules(string $zone): array
    {
        $configClass = $this->getMediaZoneConfig();

        if ($configClass && class_exists($configClass)) {
            return app($configClass)->rules($zone);
        }

        return $this->getDefaultZoneRules($zone);
    }

    /**
     * Get default validation rules for a zone.
     */
    protected function getDefaultZoneRules(string $zone): array
    {
        $maxSize = config('media-zone.validation.max_file_size');
        $mimeTypes = implode(',', config('media-zone.validation.allowed_mime_types'));

        return [
            $zone => [
                'required',
                'file',
                "max:{$maxSize}",
            ],
        ];
    }
}