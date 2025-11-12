<?php

namespace OKamal\LaravelMediaZone\Console;

use Illuminate\Console\Command;
use OKamal\LaravelMediaZone\Services\MediaZoneService;

class CleanupTempMediaCommand extends Command
{
    protected $signature = 'media-zone:cleanup';
    protected $description = 'Clean up old temporary media files';

    public function handle(MediaZoneService $service): int
    {
        $this->info('Cleaning up temporary media files...');

        $count = $service->cleanupTempFiles();

        $this->info("Deleted {$count} temporary file(s).");

        return self::SUCCESS;
    }
}