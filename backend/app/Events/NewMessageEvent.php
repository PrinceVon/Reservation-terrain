<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Message;
use App\Models\Reservation;
use App\Models\Subscription;

class NewMessageEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $reservation;
    public $subscription;

    /**
     * Create a new event instance.
     */
    public function __construct(Message $message, $context)
    {
        $this->message = $message;
        
        // Déterminer le type de contexte (réservation ou abonnement)
        if ($context instanceof Reservation) {
            $this->reservation = $context;
            $this->subscription = null;
        } elseif ($context instanceof Subscription) {
            $this->subscription = $context;
            $this->reservation = null;
        }
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        if ($this->reservation) {
            return [
                new PrivateChannel('reservation.' . $this->reservation->id),
            ];
        } elseif ($this->subscription) {
            return [
                new PrivateChannel('subscription.' . $this->subscription->id),
                new Channel('subscriptions'), // Canal général pour les notifications
            ];
        }
        
        return [];
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        if ($this->reservation) {
            return [
                'message' => $this->message->load('user'),
                'reservation_id' => $this->reservation->id,
                'type' => 'new_message'
            ];
        } elseif ($this->subscription) {
            return [
                'message' => $this->message->load('user'),
                'subscription_id' => $this->subscription->id,
                'type' => 'new_message'
            ];
        }
        
        return [];
    }
} 