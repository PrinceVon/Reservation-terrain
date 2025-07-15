<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Reservation;

class ReservationAlreadyApprovedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $reservation;
    public $adminName;

    public function __construct(Reservation $reservation, $adminName)
    {
        $this->reservation = $reservation;
        $this->adminName = $adminName;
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
            'message' => 'La réservation a déjà été approuvée par ' . $this->adminName . '.'
        ];
    }
} 