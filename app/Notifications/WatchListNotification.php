<?php

namespace App\Notifications;

use App\Models\WatchList;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WatchListNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $type;

    protected $movieName;

    protected $year;

    public function __construct($type = 'backup', $movieName = null, $year = null)
    {
        $this->type = $type;
        $this->movieName = $movieName;
        $this->year = $year ?? date('Y');
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject($this->getSubject())
            ->greeting('Hello '.$notifiable->name.'!');

        switch ($this->type) {
            case 'backup_created':
                $mail->line('Your movie watchlist has been automatically backed up.')
                    ->line('Backup includes all your movies and ratings.')
                    ->action('View Watchlist', url('/'))
                    ->line('This backup was created to keep your data safe.');
                break;

            case 'monthly_summary':
                $stats = $this->getMonthlyStats();
                $mail->line('Here\'s your monthly watchlist summary for '.$this->year.':')
                    ->line("📊 Total Movies: {$stats['total']}")
                    ->line("✅ Watched: {$stats['done']}")
                    ->line("🎬 Currently Watching: {$stats['watching']}")
                    ->line("📋 Pending: {$stats['pending']}")
                    ->line("⭐ Average Rating: {$stats['avg_rating']}")
                    ->action('View Dashboard', url('/dashboard'))
                    ->line('Keep tracking your movies!');
                break;

            case 'movie_added':
                $mail->line('A new movie/series has been added to your watchlist:')
                    ->line("🎬 {$this->movieName}")
                    ->action('View Watchlist', url('/'))
                    ->line('Happy watching!');
                break;

            case 'milestone_reached':
                $mail->line('🎉 Congratulations! You\'ve reached a milestone!')
                    ->line($this->movieName)
                    ->action('View Achievements', url('/dashboard'))
                    ->line('Keep up the great work!');
                break;

            default:
                $mail->line('Your movie watchlist has been updated.')
                    ->action('View Watchlist', url('/'));
        }

        return $mail->line('Thank you for using Movie Tracker!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => $this->type,
            'movie_name' => $this->movieName,
            'year' => $this->year,
            'message' => $this->getSubject(),
        ];
    }

    protected function getSubject(): string
    {
        return match ($this->type) {
            'backup_created' => '✅ Movie Tracker Backup Created',
            'monthly_summary' => "📊 Your {$this->year} Watchlist Summary",
            'movie_added' => "🎬 New Movie Added: {$this->movieName}",
            'milestone_reached' => '🎉 Milestone Reached!',
            default => 'Movie Tracker Update',
        };
    }

    protected function getMonthlyStats(): array
    {
        $watchlists = WatchList::where('associated_year', $this->year)->get();

        return [
            'total' => $watchlists->count(),
            'done' => $watchlists->where('watch_status', 'Done')->count(),
            'watching' => $watchlists->where('watch_status', 'Watching')->count(),
            'pending' => $watchlists->where('watch_status', 'Pending')->count(),
            'avg_rating' => $watchlists->whereNotNull('rating')->where('rating', '>', 0)->avg('rating') ?? 'N/A',
        ];
    }

    public static function sendBackupNotification($user)
    {
        $user->notify(new self('backup_created'));
    }

    public static function sendMonthlySummary($user)
    {
        $user->notify(new self('monthly_summary', null, date('Y')));
    }

    public static function sendMovieAdded($user, $movieName)
    {
        $user->notify(new self('movie_added', $movieName));
    }
}
