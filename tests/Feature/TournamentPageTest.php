<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Team;
use App\Models\User;
use App\Notifications\TeamRejectedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TournamentPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_renders_successfully(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('UNAMA');
        $response->assertSee('TOURNAMENT');
        $response->assertSee('FUTSAL');
        $response->assertSee('MOBILE LEGENDS');
        $response->assertSee('Leaderboard Sementara');
        $response->assertSee('FTI FC');
    }

    public function test_unified_auth_portal_renders_with_ml_and_futsal_choices(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('Masuk');
        $response->assertSee('Buat Akun');
        $response->assertSee('Mobile Legends');
        $response->assertSee('Futsal');
    }

    public function test_registering_ml_account_redirects_to_ml_dashboard_and_registers_ml_team(): void
    {
        $registerResponse = $this->post(route('register.submit'), [
            'name' => 'Rizky Gamer',
            'email' => 'rizky@unama.ac.id',
            'tournament_category' => 'ml',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $registerResponse->assertRedirect(route('dashboard.ml'));
        $this->assertAuthenticated();

        $teamResponse = $this->post(route('dashboard.teams.store', 'ml'), [
            'participant_type' => 'mahasiswa',
            'team_name' => 'TI Phantom',
            'department' => 'Teknik Informatika',
            'captain_name' => 'Rizky Gamer',
            'captain_nim' => '8020220010',
            'whatsapp' => '081234567890',
            'members' => [
                ['name' => 'Rizky', 'nim' => '8020220010', 'extra' => 'PhantomX'],
                ['name' => 'Andi', 'nim' => '8020220011', 'extra' => 'ShadowML'],
            ],
        ]);

        $teamResponse->assertRedirect(route('dashboard.ml'));
        $this->assertDatabaseHas('teams', [
            'category' => 'ml',
            'participant_type' => 'mahasiswa',
            'team_name' => 'TI Phantom',
            'captain_nim' => '8020220010',
            'status' => 'Menunggu Pembayaran',
        ]);

        Storage::fake('public');
        $team = Team::where('team_name', 'TI Phantom')->firstOrFail();

        $validPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

        $paymentResponse = $this->post(route('dashboard.teams.payment', $team), [
            'payment_method' => 'Bank BRI',
            'payment_sender' => 'Rizky Gamer',
            'payment_proof' => UploadedFile::fake()->createWithContent('bukti.png', $validPng),
        ]);

        $paymentResponse->assertRedirect(route('dashboard.ml'));
        $team->refresh();
        $this->assertSame('Menunggu Verifikasi', $team->status);
        $this->assertNotNull($team->payment_proof);
        Storage::disk('public')->assertExists($team->payment_proof);
    }

    public function test_registering_futsal_account_redirects_to_futsal_dashboard_and_registers_futsal_team(): void
    {
        $registerResponse = $this->post(route('register.submit'), [
            'name' => 'Budi Striker',
            'email' => 'budi@unama.ac.id',
            'tournament_category' => 'futsal',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $registerResponse->assertRedirect(route('dashboard.futsal'));
        $this->assertAuthenticated();

        $teamResponse = $this->post(route('dashboard.teams.store', 'futsal'), [
            'participant_type' => 'umum',
            'team_name' => 'Jambi Allstar',
            'department' => 'Komunitas Jambi',
            'captain_name' => 'Budi Striker',
            'captain_nim' => '1571012345678901',
            'whatsapp' => '081298765432',
            'members' => [
                ['name' => 'Budi', 'nim' => '1571012345678901', 'extra' => '#10'],
                ['name' => 'Andi', 'nim' => '1571012345678902', 'extra' => '#7'],
            ],
        ]);

        $teamResponse->assertRedirect(route('dashboard.futsal'));
        $this->assertDatabaseHas('teams', [
            'category' => 'futsal',
            'participant_type' => 'umum',
            'team_name' => 'Jambi Allstar',
            'captain_nim' => '1571012345678901',
        ]);
    }

    public function test_unified_login_redirects_to_correct_category_dashboard(): void
    {
        $mlUser = User::factory()->create([
            'email' => 'mlplayer@unama.ac.id',
            'tournament_category' => 'ml',
            'password' => 'secret123',
        ]);

        $response = $this->post(route('login.submit'), [
            'login' => 'mlplayer@unama.ac.id',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('dashboard.ml'));
        $this->assertAuthenticatedAs($mlUser);

        // Visiting futsal dashboard should redirect back to ml dashboard
        $this->get(route('dashboard.futsal'))->assertRedirect(route('dashboard.ml'));

        // Non-admin cannot access admin dashboard
        $this->get(route('dashboard.admin'))->assertRedirect(route('dashboard.ml'));
    }

    public function test_admin_can_login_and_verify_registered_teams(): void
    {
        $this->seed();

        $participant = User::factory()->create(['tournament_category' => 'ml']);
        $team = $participant->teams()->create([
            'category' => 'ml',
            'team_name' => 'TI Phantom',
            'department' => 'Teknik Informatika',
            'captain_name' => 'Rizky',
            'whatsapp' => '081234567890',
            'roster' => '1. Rizky',
            'status' => 'Menunggu Verifikasi',
        ]);

        $loginResponse = $this->post(route('login.submit'), [
            'login' => 'admin@unama.ac.id',
            'password' => 'admin123',
        ]);

        $loginResponse->assertRedirect(route('dashboard.admin'));

        $this->get(route('dashboard.admin'))
            ->assertStatus(200)
            ->assertSee('TI Phantom');

        $this->patch(route('dashboard.admin.teams.status', $team), [
            'status' => 'Terverifikasi',
        ])->assertRedirect();

        $this->assertDatabaseHas('teams', [
            'id' => $team->id,
            'status' => 'Terverifikasi',
        ]);
    }

    public function test_admin_rejection_requires_reason_and_notifies_captain(): void
    {
        Notification::fake();
        Config::set('services.fonnte.token', '');
        $this->seed();

        $participant = User::factory()->create([
            'email' => 'ketua@unama.ac.id',
            'tournament_category' => 'futsal',
        ]);

        $team = $participant->teams()->create([
            'category' => 'futsal',
            'participant_type' => 'mahasiswa',
            'team_name' => 'FTI FC',
            'department' => 'FTI',
            'captain_name' => 'Budi',
            'captain_nim' => '8020220001',
            'whatsapp' => '081234567890',
            'roster' => '1. Budi',
            'status' => 'Menunggu Verifikasi',
        ]);

        $this->post(route('login.submit'), [
            'login' => 'admin@unama.ac.id',
            'password' => 'admin123',
        ]);

        $response = $this->patch(route('dashboard.admin.teams.status', $team), [
            'status' => 'Ditolak',
            'rejection_reason' => 'Bukti transfer kurang jelas',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('wa_notify_url');

        $this->assertDatabaseHas('teams', [
            'id' => $team->id,
            'status' => 'Ditolak',
            'rejection_reason' => 'Bukti transfer kurang jelas',
        ]);

        Notification::assertSentTo($participant, TeamRejectedNotification::class);
    }

    public function test_admin_rejection_sends_automated_whatsapp_bot_when_fonnte_token_is_set(): void
    {
        Notification::fake();
        Http::fake([
            'https://api.fonnte.com/send' => Http::response(['status' => true], 200),
        ]);
        Config::set('services.fonnte.token', 'fonnte-demo-token');

        $this->seed();

        $participant = User::factory()->create(['tournament_category' => 'ml']);
        $team = $participant->teams()->create([
            'category' => 'ml',
            'participant_type' => 'umum',
            'team_name' => 'Jambi Phantom',
            'department' => 'Umum',
            'captain_name' => 'Rizky',
            'captain_nim' => '1571012345678901',
            'whatsapp' => '081234567890',
            'roster' => '1. Rizky',
            'status' => 'Menunggu Verifikasi',
        ]);

        $this->post(route('login.submit'), [
            'login' => 'admin@unama.ac.id',
            'password' => 'admin123',
        ]);

        $response = $this->patch(route('dashboard.admin.teams.status', $team), [
            'status' => 'Ditolak',
            'rejection_reason' => 'Nominal transfer kurang',
        ]);

        $response->assertRedirect();
        $response->assertSessionMissing('wa_notify_url');

        Http::assertSent(function ($request): bool {
            return $request->url() === 'https://api.fonnte.com/send'
                && $request->hasHeader('Authorization', 'fonnte-demo-token')
                && $request['target'] === '6281234567890'
                && str_contains((string) $request['message'], 'Nominal transfer kurang');
        });
    }
}
