<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ClientResetPassword extends ResetPassword
{
    protected function resetUrl($notifiable)
    {
        return route('store.password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);
    }

    protected function buildMailMessage($url)
    {
        $minutes = config('auth.passwords.clients.expire');

        return (new MailMessage)
            ->subject('Restablecé tu contraseña de BallesTech')
            ->greeting('Hola')
            ->line('Recibimos un pedido para cambiar la contraseña de tu cuenta de la tienda.')
            ->action('Restablecer contraseña', $url)
            ->line("El enlace vence en {$minutes} minutos.")
            ->line('Si no pediste el cambio, podés ignorar este correo.');
    }
}
