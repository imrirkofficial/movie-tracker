<?php

namespace App\Console\Commands;

use App\Models\WatchList;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class RestoreDatabase extends Command
{
    protected $signature = 'app:restore-database {filename : The backup filename to restore from} {--force : Skip confirmation}';

    protected $description = 'Restore movie tracker database from a JSON backup';

    public function handle()
    {
        $filename = $this->argument('filename');
        $backupDir = storage_path('app/backups');
        $filepath = "{$backupDir}/{$filename}";

        if (! File::exists($filepath)) {
            $this->error("Backup file not found: {$filename}");
            $this->line('Available backups:');
            $this->listBackups();

            return 1;
        }

        if (! $this->option('force')) {
            if (! $this->confirm('This will replace ALL current data. Are you sure?')) {
                $this->info('Restore cancelled.');

                return 0;
            }
        }

        $this->info('Reading backup file...');

        try {
            $content = File::get($filepath);
            $data = json_decode($content, true);

            if (! $data || ! isset($data['database'])) {
                $this->error('Invalid backup file format.');

                return 1;
            }

            $this->info('Clearing existing data...');
            WatchList::truncate();

            $this->info('Restoring watch lists...');
            $count = 0;
            foreach ($data['database']['watch_lists'] ?? [] as $item) {
                unset($item['id']);
                WatchList::create($item);
                $count++;
            }

            $this->info('Restore completed successfully!');
            $this->line("Restored {$count} watch list items.");

            return 0;
        } catch (\Exception $e) {
            $this->error('Failed to restore: '.$e->getMessage());

            return 1;
        }
    }

    protected function listBackups()
    {
        $backupDir = storage_path('app/backups');

        if (! File::exists($backupDir)) {
            $this->line('  No backups found.');

            return;
        }

        $files = File::files($backupDir);
        $backups = collect($files)
            ->filter(fn ($file) => str_contains($file->getFilename(), 'movie_tracker_backup_'))
            ->sortByDesc(fn ($file) => $file->getMTime());

        if ($backups->isEmpty()) {
            $this->line('  No backups found.');

            return;
        }

        foreach ($backups as $file) {
            $size = $this->formatBytes($file->getSize());
            $date = date('Y-m-d H:i:s', $file->getMTime());
            $this->line("  - {$file->getFilename()} ({$size}) [{$date}]");
        }
    }

    protected function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }

        return round($bytes, 2).' '.$units[$i];
    }
}
