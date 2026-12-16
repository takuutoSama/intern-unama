<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Team;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class WhatsAppService
{
    /**
     * Send an automated WhatsApp rejection message to the team captain via Fonnte API.
     */
    public function sendRejectionMessage(Team $team): bool
    {
        $token = (string) config('services.fonnte.token', '');

        if ($token === '') {
            return false;
        }

        $target = $this->normalizePhone((string) $team->whatsapp);

        if ($target === '') {
            return false;
        }

        $categoryLabel = $team->category === 'ml' ? 'Mobile Legends' : 'Futsal';
        $reason = $team->rejection_reason ?: 'Data atau bukti pembayaran perlu diperbaiki.';

        $message = "Halo {$team->captain_name}, pendaftaran tim *{$team->team_name}* ({$categoryLabel}) pada *INTERN UNAMA 2026* belum dapat diverifikasi (Ditolak).\n\n"
            ."Alasan: {$reason}\n\n"
            .'Silakan login kembali ke portal peserta untuk memperbaiki data dan mengunggah ulang bukti pembayaran. Terima kasih!';

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])
                ->timeout(10)
                ->asForm()
                ->post('https://api.fonnte.com/send', [
                    'target' => $target,
                    'message' => $message,
                    'countryCode' => '62',
                ]);

            if (! $response->successful()) {
                Log::warning('Fonnte API gagal mengirim pesan WA.', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return false;
            }

            return true;
        } catch (Throwable $e) {
            Log::warning('Error saat menghubungi Fonnte API: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Normalize Indonesian phone number to 62xxx format.
     */
    private function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        if (! str_starts_with($digits, '62')) {
            return '62'.$digits;
        }

        return $digits;
    }
}
