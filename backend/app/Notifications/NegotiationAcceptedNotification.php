<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Reservation;

class NegotiationAcceptedNotification extends Notification
{
    use Queueable;

    public $reservation;
    public $acceptor;

    public function __construct(Reservation $reservation, $acceptor)
    {
        $this->reservation = $reservation;
        $this->acceptor = $acceptor;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        $acceptorName = $this->acceptor->name;
        $acceptorRole = $this->acceptor->role;
        
        if ($acceptorRole === 'admin') {
            $messageText = "Un admin ({$acceptorName}) a accepté votre proposition de négociation !";
        } else {
            $messageText = "Le client ({$acceptorName}) a accepté votre proposition de négociation !";
        }

        return [
            'reservation_id' => $this->reservation->id,
            'terrain' => $this->reservation->terrain->name,
            'date' => $this->reservation->date,
            'start_time' => $this->reservation->start_time,
            'end_time' => $this->reservation->end_time,
            'message' => $messageText,
            'acceptor_name' => $acceptorName,
            'acceptor_role' => $acceptorRole,
            'final_price' => $this->reservation->price
        ];
    }
}
