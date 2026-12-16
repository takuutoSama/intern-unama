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
                'title' => 'Pengumuman Pendaftaran Turnamen INTERN UNAMA 2026',
                'summary' => 'Pendaftaran resmi dibuka untuk seluruh mahasiswa aktif Universitas Dinamika Bangsa pada cabang Futsal dan Mobile Legends: Bang Bang.',
                'details' => 'Setiap program studi dapat mengirimkan maksimal 2 tim per kategori. Siapkan KTM aktif dan data lengkap anggota tim sebelum batas akhir pendaftaran.',
            ],
            [
                'day' => '03',
                'month' => 'Des',
                'title' => 'Technical Meeting & Pembagian Grup',
                'summary' => 'Perwakilan kapten tim wajib hadir untuk pembacaan regulasi pertandingan, verifikasi berkas, dan pengundian bagan grup.',
                'details' => 'Dilaksanakan di Aula Utama UNAMA pukul 13.00 WIB. Kehadiran kapten bersifat wajib sebagai syarat sah keikutsertaan tim.',
            ],
            [
                'day' => '05',
                'month' => 'Des',
                'title' => 'Pelaksanaan Turnamen',
                'summary' => 'Rangkaian babak penyisihan hingga grand final akan digelar secara meriah di lingkungan kampus Universitas Dinamika Bangsa.',
                'details' => 'Pastikan seluruh pemain hadir 30 menit sebelum jadwal pertandingan dimulai dengan mengenakan seragam tim yang telah didaftarkan.',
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
     * Handle team tournament registration submissionn.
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
