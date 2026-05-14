<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct()
    {
        
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

public function toMail(object $notifiable): MailMessage
{
    return (new MailMessage)
        ->subject('Selamat Datang di ' . config('app.name') . '!')
        ->greeting('Halo, ' . $notifiable->firstname . ' ' . $notifiable->lastname . '!')
        ->line('Selamat datang! Akun Anda telah berhasil dibuat.')
        ->line('Kami sangat senang Anda bergabung bersama kami.')
        ->action('Mulai Sekarang', url('/dashboard'))
        ->line('Terima kasih telah mendaftar!');
}

public function toDatabase(object $notifiable): array
{
    return [
        'message' => 'Selamat datang, ' . $notifiable->firstname . ' ' . $notifiable->lastname . '! Akun Anda berhasil dibuat.',
        'type'    => 'welcome',
    ];
}
}