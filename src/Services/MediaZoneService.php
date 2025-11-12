<?php

namespace OKamal\LaravelMediaZone\Services;

use OKamal\LaravelMediaZone\Models\Media;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class MediaZoneService
{
    /**
     * Clean up old temporary files.
     */
    public function cleanupTempFiles(): int
    {
        if (!config('media-zone.cleanup_temp_files.enabled')) {
            return 0;
        }

        $hours = config('media-zone.cleanup_temp_files.older_than_hours', 24);
        $cutoff = Carbon::now()->subHours($hours);

        $oldTempMedia = Media::whereNull('mediable_id')
            ->where('created_at', '<', $cutoff)
            ->get();

        $count = $oldTempMedia->count();

        $oldTempMedia->each->delete();

        return $count;
    }

    /**
     * Get storage statistics.
     */
    public function getStorageStats(): array
    {
        $disk = config('media-zone.disk');

        return [
            'total_files' => Media::count(),
            'total_size' => Media::sum('size'),
            'temp_files' => Media::whereNull('mediable_id')->count(),
            'disk_usage' => Storage::disk($disk)->size(config('media-zone.base_path')),
        ];
    }
}