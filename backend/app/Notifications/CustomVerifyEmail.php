<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail as BaseVerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class CustomVerifyEmail extends BaseVerifyEmail
{
    protected function buildMailMessage($url)
    {
        return (new MailMessage)
            ->subject('Vérification de votre adresse e-mail')
            ->greeting('Bonjour !')
            ->line('Merci de vous être inscrit sur FIVE CITY SPORTS.')
            ->line("Veuillez cliquer sur le bouton ci-dessous pour vérifier votre adresse e-mail et activer votre compte.")
            ->action('Vérifier mon adresse e-mail', $url)
            ->line("Si vous n'avez pas créé de compte, aucune action supplémentaire n'est requise.")
            ->line("Sportivement,")
            ->salutation("FIVE CITY SPORTS");
    }

    // On retire la personnalisation du lien pour garder le lien backend signé
    // public function verificationUrl($notifiable)
    // {
    //     $temporarySignedURL = parent::verificationUrl($notifiable);
    //     return str_replace(
    //         url(config('app.url')).'/api/email/verify',
    //         'http://localhost:5173/verify-email',
    //         $temporarySignedURL
    //     );
    // }

    // public function sendEmailVerificationNotification()
    // {
    //     $this->notify(new \App\Notifications\CustomVerifyEmail);
    // }
} 