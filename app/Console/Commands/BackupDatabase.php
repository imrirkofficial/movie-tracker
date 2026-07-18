<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\WatchList;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class BackupDatabase extends Command
{
    protected $signature = 'app:backup-database {--keep=5 : Number of backups to keep}';

    protected $description = 'Create a JSON backup of the movie tracker database';

    public function handle()
    {
        $this->info('Starting database backup...');

        $backupDir = storage_path('app/backups');
        if (! File::exists($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }

        $timestamp = now()->format('Y-m-d_His');
        $filename = "movie_tracker_backup_{$timestamp}.json";
        $filepath = "{$backupDir}/{$filename}";

        $backupData = [
            'created_at' => now()->toIso8601String(),
            'version' => '1.0',
            'database' => [
                'watch_lists' => WatchList::all()->toArray(),
                'users' => User::select(['id', 'name', 'email', 'created_at', 'updated_at'])->get()->toArray(),
            ],
            'total_records' => [
                'watch_lists' => WatchList::count(),
                'users' => User::count(),
            ],
        ];

        $jsonContent = json_encode($backupData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        if (File::put($filepath, $jsonContent) === false) {
            $this->error('Failed to write backup file!');

            return 1;
        }

        $filesize = File::size($filepath);
        $this->info('Backup created successfully!');
        $this->line("File: {$filename}");
        $this->line('Size: '.$this->formatBytes($filesize));
        $this->line("Location: {$filepath}");

        $this->cleanupOldBackups((int) $this->option('keep'));

        return 0;
    }

    protected function cleanupOldBackups(int $keep)
    {
        $backupDir = storage_path('app/backups');
        $files = File::files($backupDir);

        $backups = collect($files)
            ->filter(fn ($file) => str_contains($file->getFilename(), 'movie_tracker_backup_'))
            ->sortBy(fn ($file) => $file->getMTime())
            ->reverse();

        if ($backups->count() > $keep) {
            $toDelete = $backups->skip($keep);
            $deletedCount = 0;

            foreach ($toDelete as $file) {
                if (File::delete($file->getPathname())) {
                    $deletedCount++;
                }
            }

            if ($deletedCount > 0) {
                $this->warn("Cleaned up {$deletedCount} old backup(s). Keeping latest {$keep}.");
            }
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
