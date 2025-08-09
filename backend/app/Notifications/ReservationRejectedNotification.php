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
        $message = 'Votre réservation a été rejetée.';
        
        if ($this->reservation->rejection_reason) {
            $message .= ' Motif: ' . $this->reservation->rejection_reason;
        } else {
            $message .= ' Veuillez contacter l\'administration pour plus d\'informations.';
        }

        return [
            'reservation_id' => $this->reservation->id,
            'terrain' => $this->reservation->terrain->name,
            'date' => $this->reservation->date,
            'start_time' => $this->reservation->start_time,
            'end_time' => $this->reservation->end_time,
            'message' => $message,
            'rejection_reason' => $this->reservation->rejection_reason
        ];
    }
} 