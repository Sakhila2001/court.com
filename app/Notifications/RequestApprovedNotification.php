<?php

namespace App\Notifications;

use App\Models\CaseCategory;
use App\Models\CaseCategoryModel;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class RequestApprovedNotification extends Notification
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
                    ->subject('Your Update Request Has Been Approved')
                    ->line('Your update request for a case category has been approved.')
                    ->action('View Details', url('/supreme/case_category/details/' . $this->caseCategory->id))
                    ->line('Thank you for your patience.');
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray($notifiable)
    {
        return [
            'message' => 'Your update request has been approved.',
            'case_category_id' => $this->caseCategory->id,
        ];
    }
}
