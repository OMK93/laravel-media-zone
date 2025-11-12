<?php

namespace OKamal\LaravelMediaZone\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'media';

    /**
     * The attributes that aren't mass assignable.
     */
    protected $guarded = ['id'];

    /**
     * The accessors to append to the model's array form.
     */
    protected $appends = ['url', 'human_size'];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        // Auto-delete physical file when Media record is deleted
        static::deleting(function ($media) {
            if (config('media-zone.auto_delete_files')) {
                Storage::disk(config('media-zone.disk'))->delete($media->storage_path);
            }

            // Delete pivot records
            if (config('media-zone.relationship_type') === 'many-to-many') {
                \DB::table('mediables')->where('media_id', $media->id)->delete();
            }
        });
    }

    /**
     * Get all models that have this media attached (many-to-many).
     */
    public function mediables(): MorphToMany
    {
        return $this->morphedByMany(
            config('media-zone.morph_map.mediable', Model::class),
            'mediable',
            'mediables'
        )->withTimestamps();
    }

    /**
     * Get the URL attribute.
     */
    public function getUrlAttribute(): string
    {
        $disk = config('media-zone.disk');
        $urlBase = config('media-zone.url_base');

        if ($urlBase) {
            return rtrim($urlBase, '/') . '/' . ltrim($this->storage_path, '/');
        }

        return Storage::disk($disk)->url($this->storage_path);
    }

    /**
     * Check if the media is an image.
     */
    public function isImage(): bool
    {
        return str_starts_with($this->mime_type, 'image/');
    }

    /**
     * Check if the media is a video.
     */
    public function isVideo(): bool
    {
        return str_starts_with($this->mime_type, 'video/');
    }

    /**
     * Check if the media is a document.
     */
    public function isDocument(): bool
    {
        return in_array($this->mime_type, [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * Get human-readable file size.
     */
    public function getHumanSizeAttribute(): string
    {
        $size = $this->size;

        if ($size < 1024) {
            return $size . ' B';
        }

        if ($size < 1024 * 1024) {
            return round($size / 1024, 2) . ' KB';
        }

        if ($size < 1024 * 1024 * 1024) {
            return round($size / (1024 * 1024), 2) . ' MB';
        }

        return round($size / (1024 * 1024 * 1024), 2) . ' GB';
    }
}