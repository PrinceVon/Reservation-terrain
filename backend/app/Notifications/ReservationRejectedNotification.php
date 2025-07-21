<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Reservation;

class ReservationRejectedNotification extends Notification
{
    use Queueable;

    public $reservation;

    public function __construct(Reservation $reservation)
    {
        $this->reservation = $reservation;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'reservation_id' => $this->reservation->id,
            'terrain' => $this->reservation->terrain->name,
            'date' => $this->reservation->date,
            'start_time' => $this->reservation->start_time,
            'end_time' => $this->reservation->end_time,
            'message' => 'Votre réservation a été rejetée. Veuillez contacter l\'administration pour plus d\'informations.'
        ];
    }
} 