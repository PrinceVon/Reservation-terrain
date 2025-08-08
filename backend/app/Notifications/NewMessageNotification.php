<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Reservation;
use App\Models\Message;

class NewMessageNotification extends Notification
{
    use Queueable;

    public $reservation;
    public $message;

    public function __construct(Reservation $reservation, Message $message)
    {
        $this->reservation = $reservation;
        $this->message = $message;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        $senderName = $this->message->user->name;
        $senderRole = $this->message->user->role;
        
        if ($senderRole === 'admin') {
            $messageText = "Nouveau message de l'admin {$senderName}";
            if ($this->message->proposed_price) {
                $messageText .= " - Nouvelle proposition : {$this->message->proposed_price} FCFA";
            }
        } else {
            $messageText = "Nouveau message du client {$senderName}";
            if ($this->message->proposed_price) {
                $messageText .= " - Nouvelle proposition : {$this->message->proposed_price} FCFA";
            }
        }

        return [
            'reservation_id' => $this->reservation->id,
            'terrain' => $this->reservation->terrain->name,
            'date' => $this->reservation->date,
            'start_time' => $this->reservation->start_time,
            'end_time' => $this->reservation->end_time,
            'message' => $messageText,
            'sender_name' => $senderName,
            'sender_role' => $senderRole,
            'message_content' => $this->message->content,
            'proposed_price' => $this->message->proposed_price
        ];
    }
}
