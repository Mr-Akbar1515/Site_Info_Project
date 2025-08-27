<?php

namespace App\Notifications;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProjectRevisionNeeded extends Notification implements ShouldQueue
{
    use Queueable;

    protected $project;
    protected $notes;

    /**
     * Create a new notification instance.
     */
    public function __construct(Project $project, string $notes)
    {
        $this->project = $project;
        $this->notes = $notes;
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
        // In a future version, we could link to the project's edit page.
        // For now, we link to the dashboard.
        $url = route('dashboard');

        return (new MailMessage)
                    ->subject('Revision Needed for Project: ' . $this->project->name)
                    ->greeting('Hello, ' . $notifiable->name)
                    ->line('A revision has been requested for your project submission, "' . $this->project->name . '".')
                    ->line('Please review the notes below and update your submission.')
                    ->panel('Revision Notes: ' . $this->notes) // A panel to highlight the notes
                    ->action('Go to Dashboard', $url);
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
            'message' => 'Revision needed for your project "' . $this->project->name . '".',
            'link' => route('dashboard'), // Or a future project edit page
        ];
    }
}
