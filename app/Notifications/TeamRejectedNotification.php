<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Team;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TeamRejectedNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Team $team)
    {
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $categoryLabel = $this->team->category === 'ml' ? 'Mobile Legends' : 'Futsal';
        $reason = $this->team->rejection_reason ?: 'Data atau bukti pembayaran perlu diperbaiki.';

        return (new MailMessage)
            ->subject("Pendaftaran Tim {$this->team->team_name} Ditolak — INTERN UNAMA 2026")
            ->greeting("Halo {$this->team->captain_name},")
            ->line("Pendaftaran tim **{$this->team->team_name}** pada cabang **{$categoryLabel}** belum dapat diverifikasi oleh panitia.")
            ->line("**Alasan Penolakan:** {$reason}")
            ->line('Silakan masuk kembali ke dasbor tim kamu untuk memperbaiki data dan mengunggah ulang bukti pembayaran.')
            ->action('Buka Dasbor Tim', route($this->team->category === 'ml' ? 'dashboard.ml' : 'dashboard.futsal'))
            ->line('Terima kasih telah berpartisipasi di INTERN UNAMA 2026!');
    }
}
