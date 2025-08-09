<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Subscription;

class NewSubscriptionNotification extends Notification
{
    use Queueable;

    protected $subscription;

    /**
     * Create a new notification instance.
     */
    public function __construct(Subscription $subscription)
    {
        $this->subscription = $subscription;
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
            ->subject('Nouvel abonnement en attente d\'approbation')
            ->line('Un nouvel abonnement a été créé et nécessite votre approbation.')
            ->line('Client: ' . $this->subscription->user->name)
            ->line('Terrain: ' . $this->subscription->terrain->name)
            ->line('Prix mensuel: ' . number_format($this->subscription->price_per_month, 0, ',', ' ') . ' FCFA')
            ->action('Voir l\'abonnement', url('/admin/subscriptions/' . $this->subscription->id))
            ->line('Merci d\'utiliser notre application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $dayNames = ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
        $selectedDays = array_map(function($day) use ($dayNames) {
            return $dayNames[$day];
        }, $this->subscription->selected_days);

        return [
            'type' => 'new_subscription',
            'title' => 'Nouvel abonnement en attente',
            'message' => 'Un nouvel abonnement a été créé par ' . $this->subscription->user->name,
            'subscription_id' => $this->subscription->id,
            'user_id' => $this->subscription->user_id,
            'terrain_id' => $this->subscription->terrain_id,
            'user_name' => $this->subscription->user->name,
            'terrain_name' => $this->subscription->terrain->name,
            'price_per_month' => $this->subscription->price_per_month,
            'selected_days' => implode(', ', $selectedDays),
            'start_time' => $this->subscription->start_time,
            'end_time' => $this->subscription->end_time,
            'start_date' => $this->subscription->start_date,
            'status' => $this->subscription->status,
            'created_at' => $this->subscription->created_at,
        ];
    }
}
