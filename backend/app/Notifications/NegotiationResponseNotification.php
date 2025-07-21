<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Reservation;
use App\Models\Message;

class NegotiationResponseNotification extends Notification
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
        return [
            'reservation_id' => $this->reservation->id,
            'terrain' => $this->reservation->terrain->name,
            'date' => $this->reservation->date,
            'start_time' => $this->reservation->start_time,
            'end_time' => $this->reservation->end_time,
            'message' => 'Un admin a répondu à votre négociation : "' . substr($this->message->content, 0, 50) . '..."',
            'admin_name' => $this->message->user->name
        ];
    }
} 