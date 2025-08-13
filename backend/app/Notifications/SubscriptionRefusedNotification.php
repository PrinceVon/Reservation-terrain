<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Subscription;

class SubscriptionRefusedNotification extends Notification
{
    use Queueable;

    public function __construct(public Subscription $subscription) {}

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'subscription_refused',
            'message' => 'La négociation d\'abonnement a été refusée.',
            'subscription_id' => $this->subscription->id,
        ];
    }
}
