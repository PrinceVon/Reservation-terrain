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
    public $sender;

    public function __construct(Reservation $reservation, Message $message)
    {
        $this->reservation = $reservation;
        $this->message = $message;
        $this->sender = $message->user;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        $senderName = $this->sender->name;
        $senderRole = $this->sender->role;
        
        if ($senderRole === 'admin') {
            $messageText = "Un admin ({$senderName}) a envoyé un message : \"" . substr($this->message->content, 0, 50) . "...\"";
        } else {
            $messageText = "Le client ({$senderName}) a envoyé un message : \"" . substr($this->message->content, 0, 50) . "...\"";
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
            'message_content' => $this->message->content
        ];
    }
}
