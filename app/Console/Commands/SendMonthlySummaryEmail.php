<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Notifications\WatchListNotification;
use Illuminate\Console\Command;

class SendMonthlySummaryEmail extends Command
{
    protected $signature = 'app:send-monthly-summary {--user= : Specific user ID}';

    protected $description = 'Send monthly watchlist summary email to users';

    public function handle()
    {
        if ($userId = $this->option('user')) {
            $users = User::where('id', $userId)->get();
        } else {
            $users = User::all();
        }

        if ($users->isEmpty()) {
            $this->info('No users found.');

            return;
        }

        $count = 0;
        foreach ($users as $user) {
            $user->notify(new WatchListNotification('monthly_summary'));
            $count++;
        }

        $this->info("Monthly summary email sent to {$count} user(s).");
    }
}
