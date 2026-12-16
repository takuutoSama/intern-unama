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
            'futsal' => [
                ['rank' => 1, 'team' => 'FTI FC', 'prodi' => 'Fakultas Teknologi Informasi', 'played' => 4, 'points' => 12],
                ['rank' => 2, 'team' => 'Teknik Informatika A', 'prodi' => 'S1 Teknik Informatika', 'played' => 4, 'points' => 10],
                ['rank' => 3, 'team' => 'Sistem Informasi', 'prodi' => 'S1 Sistem Informasi', 'played' => 4, 'points' => 8],
                ['rank' => 4, 'team' => 'Manajemen United', 'prodi' => 'S1 Manajemen', 'played' => 4, 'points' => 6],
                ['rank' => 5, 'team' => 'SIK FC', 'prodi' => 'S1 Sistem Komputer', 'played' => 4, 'points' => 4],
            ],
            'mlbb' => [
                ['rank' => 1, 'team' => 'TI Phantom', 'prodi' => 'S1 Teknik Informatika', 'played' => 4, 'points' => 12],
                ['rank' => 2, 'team' => 'SI Legends', 'prodi' => 'S1 Sistem Informasi', 'played' => 4, 'points' => 9],
                ['rank' => 3, 'team' => 'FTI Esports', 'prodi' => 'Fakultas Teknologi Informasi', 'played' => 4, 'points' => 7],
                ['rank' => 4, 'team' => 'Akuntansi Squad', 'prodi' => 'S1 Akuntansi', 'played' => 4, 'points' => 5],
                ['rank' => 5, 'team' => 'SK Nova', 'prodi' => 'S1 Sistem Komputer', 'played' => 4, 'points' => 3],
            ],
        ];

        $brackets = [
            'futsal' => [
                'quarterfinals' => [
                    ['code' => 'QF 1', 'time' => '10 Des • 14:00', 'teamA' => 'FTI FC', 'seedA' => '#1', 'scoreA' => '5', 'teamB' => 'Hukum United', 'seedB' => '#8', 'scoreB' => '2', 'winner' => 'A'],
                    ['code' => 'QF 2', 'time' => '10 Des • 15:30', 'teamA' => 'Manajemen United', 'seedA' => '#4', 'scoreA' => '3', 'teamB' => 'Akuntansi FC', 'seedB' => '#5', 'scoreB' => '1', 'winner' => 'A'],
                    ['code' => 'QF 3', 'time' => '11 Des • 14:00', 'teamA' => 'Teknik Informatika A', 'seedA' => '#2', 'scoreA' => '4', 'teamB' => 'SIK FC', 'seedB' => '#7', 'scoreB' => '2', 'winner' => 'A'],
                    ['code' => 'QF 4', 'time' => '11 Des • 15:30', 'teamA' => 'Sistem Informasi', 'seedA' => '#3', 'scoreA' => '2', 'teamB' => 'Ekonomi FC', 'seedB' => '#6', 'scoreB' => '0', 'winner' => 'A'],
                ],
                'semifinals' => [
                    ['code' => 'SF 1', 'time' => '12 Des • 15:00', 'teamA' => 'FTI FC', 'seedA' => '#1', 'scoreA' => '4', 'teamB' => 'Manajemen United', 'seedB' => '#4', 'scoreB' => '1', 'winner' => 'A'],
                    ['code' => 'SF 2', 'time' => '12 Des • 16:30', 'teamA' => 'Teknik Informatika A', 'seedA' => '#2', 'scoreA' => '3', 'teamB' => 'Sistem Informasi', 'seedB' => '#3', 'scoreB' => '2', 'winner' => 'A'],
                ],
                'final' => [
                    'code' => 'GRAND FINAL',
                    'time' => '14 Des • 19:00 WIB',
                    'format' => '2x20 Menit',
                    'teamA' => 'FTI FC',
                    'seedA' => '#1',
                    'scoreA' => 'VS',
                    'teamB' => 'Teknik Informatika A',
                    'seedB' => '#2',
                    'scoreB' => '14 Des',
                ],
            ],
            'mlbb' => [
                'quarterfinals' => [
                    ['code' => 'QF 1', 'time' => '10 Des • 13:00', 'teamA' => 'TI Phantom', 'seedA' => '#1', 'scoreA' => '2', 'teamB' => 'SK Nova', 'seedB' => '#8', 'scoreB' => '0', 'winner' => 'A'],
                    ['code' => 'QF 2', 'time' => '10 Des • 14:30', 'teamA' => 'Akuntansi Squad', 'seedA' => '#4', 'scoreA' => '2', 'teamB' => 'Manajemen X', 'seedB' => '#5', 'scoreB' => '1', 'winner' => 'A'],
                    ['code' => 'QF 3', 'time' => '11 Des • 13:00', 'teamA' => 'SI Legends', 'seedA' => '#2', 'scoreA' => '2', 'teamB' => 'Hukum Esports', 'seedB' => '#7', 'scoreB' => '0', 'winner' => 'A'],
                    ['code' => 'QF 4', 'time' => '11 Des • 14:30', 'teamA' => 'FTI Esports', 'seedA' => '#3', 'scoreA' => '2', 'teamB' => 'MI Vortex', 'seedB' => '#6', 'scoreB' => '1', 'winner' => 'A'],
                ],
                'semifinals' => [
                    ['code' => 'SF 1', 'time' => '12 Des • 14:00', 'teamA' => 'TI Phantom', 'seedA' => '#1', 'scoreA' => '2', 'teamB' => 'Akuntansi Squad', 'seedB' => '#4', 'scoreB' => '0', 'winner' => 'A'],
                    ['code' => 'SF 2', 'time' => '12 Des • 16:00', 'teamA' => 'SI Legends', 'seedA' => '#2', 'scoreA' => '2', 'teamB' => 'FTI Esports', 'seedB' => '#3', 'scoreB' => '1', 'winner' => 'A'],
                ],
                'final' => [
                    'code' => 'GRAND FINAL',
                    'time' => '14 Des • 19:30 WIB',
                    'format' => 'BO5',
                    'teamA' => 'TI Phantom',
                    'seedA' => '#1',
                    'scoreA' => 'BO5',
                    'teamB' => 'SI Legends',
                    'seedB' => '#2',
                    'scoreB' => '14 Des',
                ],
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
