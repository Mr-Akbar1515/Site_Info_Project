<?php

namespace App\Notifications;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProjectApproved extends Notification implements ShouldQueue
{
    use Queueable;

    protected $project;

    /**
     * Create a new notification instance.
     */
    public function __construct(Project $project)
    {
        $this->project = $project;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        // A surveyor doesn't have a specific project view page in this MVP,
        // so we'll just link them to their main dashboard.
        $url = route('dashboard');

        return (new MailMessage)
                    ->subject('Project Approved: ' . $this->project->name)
                    ->greeting('Congratulations, ' . $notifiable->name . '!')
                    ->line('Your project submission, "' . $this->project->name . '", has been approved by a director.')
                    ->action('Go to Dashboard', $url)
                    ->line('Thank you for your hard work!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'project_id' => $this->project->id,
            'project_name' => $this->project->name,
            'message' => 'Your project "' . $this->project->name . '" has been approved.',
            'link' => route('dashboard'), // Or a future project view page
        ];
    }
}
