<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Reservation;

class NegotiationRefusedNotification extends Notification
{
    use Queueable;

    public $reservation;
    public $refuser;

    public function __construct(Reservation $reservation, $refuser)
    {
        $this->reservation = $reservation;
        $this->refuser = $refuser;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        $refuserName = $this->refuser->name;
        $refuserRole = $this->refuser->role;
        
        if ($refuserRole === 'admin') {
            $messageText = "Un admin ({$refuserName}) a refusé votre proposition de négociation.";
        } else {
            $messageText = "Le client ({$refuserName}) a refusé votre proposition de négociation.";
        }

        return [
            'reservation_id' => $this->reservation->id,
            'terrain' => $this->reservation->terrain->name,
            'date' => $this->reservation->date,
            'start_time' => $this->reservation->start_time,
            'end_time' => $this->reservation->end_time,
            'message' => $messageText,
            'refuser_name' => $refuserName,
            'refuser_role' => $refuserRole
        ];
    }
}
