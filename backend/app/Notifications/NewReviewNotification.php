<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Review;

class NewReviewNotification extends Notification
{
    use Queueable;

    public $review;

    /**
     * Create a new notification instance.
     */
    public function __construct(Review $review)
    {
        $this->review = $review;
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
            ->subject('Nouvel avis en attente d\'approbation')
            ->line('Un nouvel avis a été soumis pour le terrain : ' . $this->review->terrain->name)
            ->line('Utilisateur : ' . $this->review->user->name)
            ->line('Note : ' . $this->review->rating . '/5')
            ->action('Voir l\'avis', url('/admin/reviews'))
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
            'type' => 'new_review',
            'title' => 'Nouvel avis en attente',
            'message' => 'Un nouvel avis a été soumis pour le terrain ' . $this->review->terrain->name,
            'review_id' => $this->review->id,
            'terrain_id' => $this->review->terrain_id,
            'user_id' => $this->review->user_id,
            'rating' => $this->review->rating,
        ];
    }
}
