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
                'details' => 'Pastikan seluruh anggota telah menyiapkan KTM aktif serta data diri lengkap sebelum batas akhir pendaftaran.',
            ],
        ];

        $schedules = [
            [
                'title' => 'Pendaftaran',
                'date' => '01 - 07 Desember 2026',
                'status' => 'completed',
                'note' => 'Registrasi online & verifikasi KTM mahasiswa aktif UNAMA.',
            ],
            [
                'title' => 'Technical Meeting',
                'date' => '08 Desember 2026',
                'status' => 'completed',
                'note' => 'Pembahasan regulasi resmi & drawing bracket pertandingan.',
            ],
            [
                'title' => 'Pelaksanaan',
                'date' => '10 - 14 Desember 2026',
                'status' => 'active',
                'note' => 'Babak penyisihan, semifinal, dan grand final memperebutkan piala rektor.',
            ],
        ];

        $leaderboards = [
            'futsal' => [],
            'mlbb' => [],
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
