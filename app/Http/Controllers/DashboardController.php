<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\User;
use App\Notifications\TeamRejectedNotification;
use App\Services\WhatsAppService;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class DashboardController extends Controller
{
    /**
     * Redirect authenticated user to their category-specific dashboard.
     */
    public function index(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        return redirect()->route($user->dashboardRoute());
    }

    /**
     * Display the Mobile Legends dashboard and team registration.
     */
    public function mlDashboard(Request $request): View|RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('dashboard.admin');
        }

        if ($user->tournament_category !== 'ml') {
            return redirect()->route('dashboard.futsal');
        }

        $teams = $user->teams()->where('category', 'ml')->latest()->get();

        return view('dashboard.ml', compact('user', 'teams'));
    }

    /**
     * Display the Futsal dashboard and team registration.
     */
    public function futsalDashboard(Request $request): View|RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('dashboard.admin');
        }

        if ($user->tournament_category !== 'futsal') {
            return redirect()->route('dashboard.ml');
        }

        $teams = $user->teams()->where('category', 'futsal')->latest()->get();

        return view('dashboard.futsal', compact('user', 'teams'));
    }

    /**
     * Store a new team registration from the user's dashboard.
     */
    public function storeTeam(Request $request, string $category): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if (! in_array($category, ['ml', 'futsal'], true) || $user->tournament_category !== $category) {
            return redirect()->route($user->dashboardRoute());
        }

        $participantType = (string) $request->input('participant_type', 'mahasiswa');

        $validated = $request->validate([
            'participant_type' => ['required', 'in:mahasiswa,alumni,dosen,umum'],
            'team_name' => ['required', 'string', 'max:80'],
            'department' => ['required', 'string', 'max:100'],
            'captain_name' => ['required', 'string', 'max:80'],
            'captain_nim' => ['required', 'string', 'max:30'],
            'whatsapp' => ['required', 'string', 'max:25'],
            'captain_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'captain_identity_photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'members' => ['required', 'array', 'min:1'],
            'members.*.name' => ['required', 'string', 'max:80'],
            'members.*.nim' => ['required', 'string', 'max:30'],
            'members.*.extra' => ['nullable', 'string', 'max:60'],
            'members.*.identity_photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'roster' => ['nullable', 'string', 'max:600'],
        ], [
            'captain_photo.image' => 'Foto ketua tim harus berupa gambar.',
            'captain_photo.mimes' => 'Format foto ketua tim harus JPG, JPEG, PNG, atau WEBP.',
            'captain_photo.max' => 'Ukuran foto ketua tim maksimal 2 MB.',
            'captain_identity_photo.required' => 'Foto identitas ketua tim wajib diunggah.',
            'captain_identity_photo.image' => 'Foto identitas ketua harus berupa gambar.',
            'captain_identity_photo.mimes' => 'Format foto identitas ketua harus JPG, JPEG, PNG, atau WEBP.',
            'captain_identity_photo.max' => 'Ukuran foto identitas ketua maksimal 2 MB.',
            'members.required' => 'Minimal masukkan 1 anggota tim.',
            'members.*.identity_photo.required' => 'Foto identitas setiap anggota tim wajib diunggah.',
            'members.*.identity_photo.image' => 'Foto identitas anggota harus berupa gambar.',
            'members.*.identity_photo.mimes' => 'Format foto identitas anggota harus JPG, JPEG, PNG, atau WEBP.',
            'members.*.identity_photo.max' => 'Ukuran foto identitas anggota maksimal 2 MB.',
        ]);

        $storedPublicFiles = [];
        $storedPrivateFiles = [];

        try {
            $members = [];

            foreach ($validated['members'] ?? [] as $index => $m) {
                $name = trim((string) ($m['name'] ?? ''));

                if ($name === '') {
                    continue;
                }

                $identityPhotoPath = null;

                if ($request->hasFile("members.{$index}.identity_photo")) {
                    $identityPhotoPath = $request->file("members.{$index}.identity_photo")
                        ->store('identity-docs', 'local');
                    $storedPrivateFiles[] = $identityPhotoPath;
                }

                $members[] = [
                    'name' => $name,
                    'nim' => trim((string) ($m['nim'] ?? '')),
                    'extra' => trim((string) ($m['extra'] ?? '')),
                    'identity_photo' => $identityPhotoPath,
                ];
            }

            if (empty($members) && empty(trim((string) ($validated['roster'] ?? '')))) {
                if (! empty($storedPrivateFiles)) {
                    Storage::disk('local')->delete($storedPrivateFiles);
                }

                return back()
                    ->withErrors(['members' => 'Minimal masukkan 1 anggota tim.'])
                    ->withInput();
            }

            $captainPhotoPath = null;

            if ($request->hasFile('captain_photo')) {
                $captainPhotoPath = $request->file('captain_photo')->store('teams/captains', 'public');
                $storedPublicFiles[] = $captainPhotoPath;
            }

            $captainIdentityPath = null;

            if ($request->hasFile('captain_identity_photo')) {
                $captainIdentityPath = $request->file('captain_identity_photo')->store('identity-docs', 'local');
                $storedPrivateFiles[] = $captainIdentityPath;
            }

            $idLabel = Team::participantTypeMeta($participantType)['id_label'];

            $rosterText = ! empty($members)
                ? collect($members)->map(function (array $m, int $idx) use ($idLabel): string {
                    $extra = trim((string) ($m['extra'] ?? ''));

                    return ($idx + 1).". {$m['name']} ({$idLabel}: {$m['nim']})".($extra !== '' ? " - {$extra}" : '');
                })->implode("\n")
                : (string) $validated['roster'];

            Team::create([
                'user_id' => $user->id,
                'category' => $category,
                'participant_type' => $validated['participant_type'],
                'team_name' => $validated['team_name'],
                'department' => $validated['department'],
                'captain_name' => $validated['captain_name'],
                'captain_nim' => $validated['captain_nim'],
                'captain_photo' => $captainPhotoPath,
                'captain_identity_photo' => $captainIdentityPath,
                'whatsapp' => $validated['whatsapp'],
                'members' => $members,
                'roster' => $rosterText,
                'status' => 'Menunggu Pembayaran',
            ]);
        } catch (Throwable $e) {
            if (! empty($storedPublicFiles)) {
                Storage::disk('public')->delete($storedPublicFiles);
            }

            if (! empty($storedPrivateFiles)) {
                Storage::disk('local')->delete($storedPrivateFiles);
            }

            throw $e;
        }

        $label = $category === 'ml' ? 'Mobile Legends' : 'Futsal';

        return redirect()
            ->route($user->dashboardRoute())
            ->with('dashboard_success', "Tim {$label} \"{$validated['team_name']}\" berhasil didaftarkan! Silakan upload bukti pembayaran untuk verifikasi panitia.");
    }

    /**
     * Serve the captain's private identity photo to admins or the owning user.
     */
    public function showCaptainIdentityPhoto(Request $request, Team $team): StreamedResponse
    {
        /** @var User $user */
        $user = $request->user();

        abort_unless($user->isAdmin() || $team->user_id === $user->id, 403);

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('local');

        abort_unless(
            $team->captain_identity_photo && $disk->exists($team->captain_identity_photo),
            404
        );

        return $disk->response($team->captain_identity_photo);
    }

    /**
     * Serve a team member's private identity photo (KTM/KTP) to admins or the owning user.
     */
    public function showMemberIdentityPhoto(Request $request, Team $team, int $index): StreamedResponse
    {
        /** @var User $user */
        $user = $request->user();

        abort_unless($user->isAdmin() || $team->user_id === $user->id, 403);

        $members = is_array($team->members) ? $team->members : [];
        $path = $members[$index]['identity_photo'] ?? null;

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('local');

        abort_unless(
            is_string($path) && $path !== '' && $disk->exists($path),
            404
        );

        return $disk->response($path);
    }

    /**
     * Upload payment proof for a registered team.
     */
    public function uploadPayment(Request $request, Team $team): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if ($team->user_id !== $user->id) {
            return redirect()->route($user->dashboardRoute());
        }

        $validated = $request->validate([
            'payment_method' => ['required', 'string', 'max:50'],
            'payment_sender' => ['required', 'string', 'max:80'],
            'payment_proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $path = $request->file('payment_proof')->store('payment-proofs', 'public');

        $team->update([
            'payment_method' => $validated['payment_method'],
            'payment_sender' => $validated['payment_sender'],
            'payment_proof' => $path,
            'paid_at' => now(),
            'status' => 'Menunggu Verifikasi',
        ]);

        return redirect()
            ->route($user->dashboardRoute())
            ->with('dashboard_success', "Bukti pembayaran tim \"{$team->team_name}\" berhasil dikirim! Menunggu verifikasi panitia.");
    }

    /**
     * Display the admin tournament management dashboard.
     */
    public function adminDashboard(Request $request): View|RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if (! $user->isAdmin()) {
            return redirect()->route($user->dashboardRoute());
        }

        $filter = $request->query('category', 'all');
        $teamsQuery = Team::with('user')->latest();

        if (in_array($filter, ['ml', 'futsal'], true)) {
            $teamsQuery->where('category', $filter);
        }

        $teams = $teamsQuery->get();

        $stats = [
            'total' => Team::count(),
            'ml' => Team::where('category', 'ml')->count(),
            'futsal' => Team::where('category', 'futsal')->count(),
            'pending' => Team::where('status', 'Menunggu Verifikasi')->count(),
        ];

        return view('dashboard.admin', compact('user', 'teams', 'stats', 'filter'));
    }

    /**
     * Update a registered team's verification status.
     */
    public function updateTeamStatus(Request $request, Team $team, WhatsAppService $whatsAppService): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if (! $user->isAdmin()) {
            return redirect()->route($user->dashboardRoute());
        }

        $validated = $request->validate([
            'status' => ['required', 'in:Menunggu Pembayaran,Menunggu Verifikasi,Terverifikasi,Ditolak'],
            'rejection_reason' => ['required_if:status,Ditolak', 'nullable', 'string', 'max:500'],
        ]);

        $team->update([
            'status' => $validated['status'],
            'rejection_reason' => $validated['status'] === 'Ditolak' ? $validated['rejection_reason'] : null,
        ]);

        if ($validated['status'] === 'Ditolak') {
            $emailSent = false;
            if ($team->user?->email) {
                try {
                    $team->user->notify(new TeamRejectedNotification($team));
                    $emailSent = true;
                } catch (Throwable $e) {
                    Log::warning('Gagal mengirim email penolakan tim: '.$e->getMessage());
                }
            }

            $waBotSent = $whatsAppService->sendRejectionMessage($team);

            $notes = [];
            if ($emailSent) {
                $notes[] = 'Email';
            }
            if ($waBotSent) {
                $notes[] = 'Bot WhatsApp';
            }

            $notifyText = ! empty($notes)
                ? ' Notifikasi '.implode(' & ', $notes).' otomatis dikirim ke ketua tim.'
                : '';

            $redirect = back()->with('dashboard_success', "Tim \"{$team->team_name}\" ditolak.{$notifyText}");

            if (! $waBotSent) {
                $redirect->with('wa_notify_url', $team->whatsappRejectionUrl())
                    ->with('wa_notify_team', $team->team_name);
            }

            return $redirect;
        }

        return back()->with('dashboard_success', "Status tim \"{$team->team_name}\" diperbarui menjadi {$validated['status']}.");
    }

    /**
     * Delete a registered team from the admin dashboard.
     */
    public function destroyTeam(Request $request, Team $team): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if (! $user->isAdmin()) {
            return redirect()->route($user->dashboardRoute());
        }

        if ($team->payment_proof && Storage::disk('public')->exists($team->payment_proof)) {
            Storage::disk('public')->delete($team->payment_proof);
        }

        if ($team->captain_photo && Storage::disk('public')->exists($team->captain_photo)) {
            Storage::disk('public')->delete($team->captain_photo);
        }

        if ($team->captain_identity_photo && Storage::disk('local')->exists($team->captain_identity_photo)) {
            Storage::disk('local')->delete($team->captain_identity_photo);
        }

        foreach (is_array($team->members) ? $team->members : [] as $member) {
            $idPhoto = $member['identity_photo'] ?? null;

            if (is_string($idPhoto) && $idPhoto !== '' && Storage::disk('local')->exists($idPhoto)) {
                Storage::disk('local')->delete($idPhoto);
            }
        }

        $teamName = $team->team_name;
        $team->delete();

        return back()->with('dashboard_success', "Tim \"{$teamName}\" telah dihapus.");
    }
}