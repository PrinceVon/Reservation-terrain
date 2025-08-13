<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Subscription;
use App\Models\Message;

class NewSubscriptionMessageNotification extends Notification
{
    use Queueable;

    public $subscription;
    public $message;

    public function __construct(Subscription $subscription, Message $message)
    {
        $this->subscription = $subscription;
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
        
        if ($senderRole === 'admin' || $senderRole === 'superadmin') {
            $messageText = "Nouveau message de l'admin {$senderName}";
            if ($this->subscription->admin_proposed_price) {
                $messageText .= " - Nouvelle proposition : {$this->subscription->admin_proposed_price} FCFA/mois";
            }
        } else {
            $messageText = "Nouveau message du client {$senderName}";
            if ($this->message->proposed_price) {
                $messageText .= " - Nouvelle proposition : {$this->message->proposed_price} FCFA/mois";
            }
        }

        return [
            'subscription_id' => $this->subscription->id,
            'terrain' => $this->subscription->terrain->name,
            'location' => $this->subscription->terrain->location->name,
            'status' => $this->subscription->status,
            'message' => $messageText,
            'sender_name' => $senderName,
            'sender_role' => $senderRole,
            'message_content' => $this->message->content,
            'proposed_price' => $this->subscription->admin_proposed_price ?? $this->message->proposed_price,
            'type' => 'subscription_message'
        ];
    }
}
