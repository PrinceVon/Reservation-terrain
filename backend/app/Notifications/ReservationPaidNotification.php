<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Reservation;

class ReservationPaidNotification extends Notification
{
    use Queueable;

    public $reservation;

    /**
     * Create a new notification instance.
     */
    public function __construct(Reservation $reservation)
    {
        $this->reservation = $reservation;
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
            ->subject('Nouvelle réservation payée')
            ->line('Une réservation a été payée avec succès.')
            ->line('Terrain: ' . $this->reservation->terrain->name)
            ->line('Client: ' . $this->reservation->user->name)
            ->line('Montant: ' . $this->reservation->price . ' FCFA')
            ->action('Voir les détails', url('/admin/reservations'));
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'reservation_paid',
            'title' => 'Réservation payée',
            'message' => 'Une réservation a été payée avec succès via FedaPay.',
            'reservation_id' => $this->reservation->id,
            'terrain_name' => $this->reservation->terrain->name,
            'client_name' => $this->reservation->user->name,
            'amount' => $this->reservation->price,
            'payment_method' => 'fedapay',
            'redirect_url' => '/admin/reservations'
        ];
    }
} 