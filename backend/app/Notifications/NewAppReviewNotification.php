<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\AppReview;

class NewAppReviewNotification extends Notification
{
    use Queueable;

    public $appReview;

    /**
     * Create a new notification instance.
     */
    public function __construct(AppReview $appReview)
    {
        $this->appReview = $appReview;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Nouvel avis d\'application en attente d\'approbation')
            ->line('Un nouvel avis a été soumis pour l\'application')
            ->line('Utilisateur : ' . $this->appReview->user->name)
            ->line('Note : ' . $this->appReview->rating . '/5')
            ->action('Voir l\'avis', url('/superadmin/app-reviews'))
            ->line('Merci d\'utiliser notre application !');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'new_app_review',
            'title' => 'Nouvel avis d\'application en attente',
            'message' => 'Un nouvel avis a été soumis pour l\'application',
            'app_review_id' => $this->appReview->id,
            'user_id' => $this->appReview->user_id,
            'rating' => $this->appReview->rating,
        ];
    }
}
