<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Subscription;

class SubscriptionStatusChangedNotification extends Notification
{
    use Queueable;

    protected $subscription;
    protected $oldStatus;
    protected $newStatus;

    /**
     * Create a new notification instance.
     */
    public function __construct(Subscription $subscription, $oldStatus, $newStatus)
    {
        $this->subscription = $subscription;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $statusMessages = [
            'en attente' => 'en attente d\'approbation',
            'approuvée' => 'approuvé et actif',
            'annulée' => 'mis en pause',
            'rejetée' => 'rejeté',
            'terminée' => 'terminé',
            'en négociation' => 'en négociation',
            'payée' => 'payé'
        ];

        $newStatusText = $statusMessages[$this->newStatus] ?? $this->newStatus;

        $mail = (new MailMessage)
            ->subject('Statut de votre abonnement mis à jour')
            ->line('Le statut de votre abonnement a été modifié.')
            ->line('Terrain: ' . $this->subscription->terrain->name)
            ->line('Nouveau statut: ' . $newStatusText);

        // Ajouter le motif de rejet si applicable
        if ($this->newStatus === 'rejetée' && $this->subscription->rejection_reason) {
            $mail->line('Motif du rejet: ' . $this->subscription->rejection_reason);
        }

        return $mail->action('Voir mon abonnement', url('/client/subscriptions/' . $this->subscription->id))
            ->line('Merci d\'utiliser notre application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $statusMessages = [
            'en attente' => 'en attente d\'approbation',
            'approuvée' => 'approuvé et actif',
            'annulée' => 'mis en pause',
            'rejetée' => 'rejeté',
            'terminée' => 'terminé',
            'en négociation' => 'en négociation',
            'payée' => 'payé'
        ];

        $newStatusText = $statusMessages[$this->newStatus] ?? $this->newStatus;

        $data = [
            'type' => 'subscription_status_changed',
            'title' => 'Statut d\'abonnement mis à jour',
            'message' => 'Votre abonnement pour ' . $this->subscription->terrain->name . ' est maintenant ' . $newStatusText,
            'subscription_id' => $this->subscription->id,
            'terrain_id' => $this->subscription->terrain_id,
            'terrain_name' => $this->subscription->terrain->name,
            'old_status' => $this->oldStatus,
            'new_status' => $this->newStatus,
            'new_status_text' => $newStatusText,
            'price_per_month' => $this->subscription->price_per_month,
            'updated_at' => now(),
        ];

        // Ajouter le motif de rejet si applicable
        if ($this->newStatus === 'rejetée' && $this->subscription->rejection_reason) {
            $data['rejection_reason'] = $this->subscription->rejection_reason;
            $data['message'] .= '. Motif: ' . $this->subscription->rejection_reason;
        }

        return $data;
    }
}
