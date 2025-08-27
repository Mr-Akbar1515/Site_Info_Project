<?php

namespace App\Notifications;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProjectSubmittedForReview extends Notification implements ShouldQueue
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
        // The route for viewing a project will be created in Module 2
        // $url = route('director.projects.show', $this->project->id);

        return (new MailMessage)
                    ->subject('New Project Submitted for Review: ' . $this->project->name)
                    ->greeting('Hello,')
                    ->line('A new project has been submitted for review by ' . $this->project->user->name . '.')
                    ->line('Project Name: ' . $this->project->name)
                    ->line('Client: ' . $this->project->client->name)
                    // ->action('View Project', $url)
                    ->line('Please log in to the dashboard to review the details.')
                    ->line('Thank you for using our application!');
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
            'message' => 'A new project "' . $this->project->name . '" has been submitted by ' . $this->project->user->name . ' and is awaiting your review.',
            // 'link' => route('director.projects.show', $this->project->id),
        ];
    }
}
