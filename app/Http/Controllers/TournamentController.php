<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TournamentController extends Controller
{
    /**
     * Display the main INTERN UNAMA Tournament landing page.
     */
    public function index(): View
    {
        $announcements = [
            [
                'day' => '01',
                'month' => 'Des',
                'title' => 'Ketentuan Anggota Tim',
                'summary' => 'Anggota tim diperbolehkan berasal dari program studi (prodi) yang berbeda, namun wajib berasal dari fakultas dan angkatan yang sama.',
                'details' => 'Pastikan seluruh anggota telah menyiapkan identitas aktif serta data diri lengkap sebelum batas akhir pendaftaran.',
            ],
            [
                'day' => '02',
                'month' => 'Des',
                'title' => 'Lokasi & HTM Futsal (±40 Tim)',
                'summary' => 'Perlombaan Futsal dilaksanakan di De Centro Futsal. HTM: Mahasiswa Rp200.000/tim, Dosen & Alumni Rp300.000/tim.',
                'details' => 'Pembayaran ditransfer ke rekening SeaBank 901362482838 a.n. Ade Febriana Wulandari.',
            ],
            [
                'day' => '03',
                'month' => 'Des',
                'title' => 'Lokasi & HTM Mobile Legends (±32 Tim)',
                'summary' => 'Opsi lokasi: Broyat, Teanol Beringin, atau Bloom. HTM: Single Slot Rp100.000, Multi Slot Rp150.000.',
                'details' => 'Pembayaran ditransfer ke rekening SeaBank 901362482838 a.n. Ade Febriana Wulandari.',
            ],
        ];

        $schedules = [
            [
                'title' => 'Pendaftaran',
                'date' => '20 Desember 2026 - 01 Januari 2027',
                'status' => 'active',
                'note' => 'Pendaftaran Futsal dibuka hingga 01 Januari 2027. Pendaftaran Mobile Legends dibuka hingga 08 Januari 2027.',
            ],
            [
                'title' => 'Technical Meeting',
                'date' => '06 Januari 2027',
                'status' => 'active',
                'note' => 'Tanggal Technical Meeting akan diumumkan lebih lanjut oleh panitia.',
            ],
            [
                'title' => 'Pelaksanaan',
                'date' => '08 - 16 Januari 2027',
                'status' => 'active',
                'note' => 'Futsal dilaksanakan pada 08 - 09 Januari 2027, sedangkan Mobile Legends dilaksanakan pada 15 - 16 Januari 2027.',
            ],
        ];

        $leaderboards = [
            'futsal' => [
                'Grup A' => [],
                'Grup B' => [],
                'Grup C' => [],
                'Grup D' => [],
            ],
        ];

        $brackets = [
            'futsal' => [
                'quarterfinals' => [],
                'semifinals' => [],
                'final' => [ ],
            ],
            'mlbb' => [
                'quarterfinals' => [ ],
                'semifinals' => [ ],
                'final' => [],
            ],
        ];

        return view('welcome', compact('announcements', 'schedules', 'leaderboards', 'brackets'));
    }

    /**
     * Handle team tournament registration submission.
     */
    public function registerTeam(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'in:futsal,mlbb'],
            'team_name' => ['required', 'string', 'max:80'],
            'department' => ['required', 'string', 'max:100'],
            'captain_name' => ['required', 'string', 'max:80'],
            'whatsapp' => ['required', 'string', 'max:25'],
            'roster' => ['required', 'string', 'max:500'],
        ]);

        $categoryLabel = $validated['category'] === 'futsal' ? 'Futsal' : 'Mobile Legends';

        return redirect()
            ->route('home')
            ->with('registration_success', "Tim \"{$validated['team_name']}\" ({$categoryLabel}) berhasil didaftarkan! Panitia akan menghubungi kapten {$validated['captain_name']} melalui WhatsApp {$validated['whatsapp']}.");
    }
}
