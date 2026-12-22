<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'category',
    'participant_type',
    'team_name',
    'department',
    'captain_name',
    'captain_nim',
    'captain_photo',
    'captain_identity_photo',
    'whatsapp',
    'members',
    'roster',
    'status',
    'rejection_reason',
    'payment_method',
    'payment_sender',
    'payment_proof',
    'paid_at',
])]
class Team extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'members' => 'array',
            'paid_at' => 'datetime',
        ];
    }

    /**
     * Get the user who registered this team.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Metadata labels for each participant type.
     *
     * @return array{badge: string, id_label: string, dept_label: string}
     */
    public static function participantTypeMeta(?string $type): array
    {
        return match ($type) {
            'alumni' => [
                'badge' => '🎓 Alumni UNAMA',
                'id_label' => 'NIM / NIK',
                'dept_label' => 'Prodi / Tahun Lulus',
            ],
            'dosen' => [
                'badge' => '👨‍🏫 Dosen UNAMA',
                'id_label' => 'NIDN / NIP',
                'dept_label' => 'Prodi / Fakultas',
            ],
            'umum' => [
                'badge' => '🌐 Umum',
                'id_label' => 'NIK',
                'dept_label' => 'Instansi / Komunitas',
            ],
            default => [
                'badge' => '🎓 Mahasiswa UNAMA',
                'id_label' => 'NIM',
                'dept_label' => 'Prodi / Fakultas',
            ],
        };
    }

    /**
     * Get the public URL for the captain's photo.
     */
    public function getCaptainPhotoUrlAttribute(): ?string
    {
        if (! $this->captain_photo) {
            return null;
        }

        return asset('storage/'.ltrim($this->captain_photo, '/'));
    }

    /**
     * Build a pre-filled WhatsApp click-to-chat URL for notifying the captain of rejection.
     */
    public function whatsappRejectionUrl(): string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->whatsapp) ?? '';

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        } elseif ($digits !== '' && ! str_starts_with($digits, '62')) {
            $digits = '62'.$digits;
        }

        $categoryLabel = $this->category === 'ml' ? 'Mobile Legends' : 'Futsal';
        $reason = $this->rejection_reason ?: 'Data atau bukti pembayaran perlu diperbaiki.';

        $message = "Halo {$this->captain_name}, pendaftaran tim *{$this->team_name}* ({$categoryLabel}) pada *INTERN UNAMA 2026* belum dapat diverifikasi (Ditolak).\n\n"
            ."Alasan: {$reason}\n\n"
            .'Silakan login kembali ke portal peserta untuk memperbaiki data dan mengunggah ulang bukti pembayaran. Terima kasih!';

        return "https://wa.me/{$digits}?text=".rawurlencode($message);
    }
}