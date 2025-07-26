<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\AppReview;

class NewAppReviewEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $appReview;
    public $message;

    /**
     * Create a new event instance.
     */
    public function __construct(AppReview $appReview, $message = 'Nouvel avis d\'application soumis')
    {
        $this->appReview = $appReview;
        $this->message = $message;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('app-reviews'),
        ];
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'app_review_id' => $this->appReview->id,
            'user_id' => $this->appReview->user_id,
            'rating' => $this->appReview->rating,
            'message' => $this->message,
        ];
    }
}
