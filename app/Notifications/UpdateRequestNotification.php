<?php

namespace App\Notifications;

use App\Models\CaseCategoryModel;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class UpdateRequestNotification extends Notification
{
    use Queueable;

    public $caseCategory;

    /**
     * Create a new notification instance.
     */
    public function __construct(CaseCategoryModel $caseCategory)
    {
        $this->caseCategory = $caseCategory;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable)
    {
        return ['mail', 'database']; // Notify via email and database
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('New Update Request Submitted')
                    ->line('A new update request has been submitted.')
                    ->action('View Request', url('/supreme/case_category/pending_requests'))
                    ->line('Please review and take action.');
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray($notifiable)
    {
        return [
            'message' => 'A new update request has been submitted.',
            'case_category_id' => $this->caseCategory->id,
        ];
    }
}
