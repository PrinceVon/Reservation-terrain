<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Subscription;

class SubscriptionAcceptedNotification extends Notification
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
            'type' => 'subscription_accepted',
            'message' => 'La négociation d\'abonnement a été acceptée.',
            'subscription_id' => $this->subscription->id,
        ];
    }
}
