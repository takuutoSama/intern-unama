<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class AuthController extends Controller
{
    /**
     * Show the unified login & registration portal.
     */
    public function showPortal(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            /** @var User $user */
            $user = Auth::user();

            return redirect()->route($user->dashboardRoute());
        }

        $defaultTab = $request->routeIs('register') ? 'register' : 'login';
        $preselectedCategory = in_array($request->query('category'), ['ml', 'futsal'], true)
            ? (string) $request->query('category')
            : 'futsal';

        return view('auth.portal', compact('defaultTab', 'preselectedCategory'));
    }

    /**
     * Authenticate user using NIM or email and redirect to their category dashboard.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginField = filter_var($credentials['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'nim';

        if (! Auth::attempt([$loginField => $credentials['login'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            return back()
                ->withErrors(['login' => 'NIM/Email atau kata sandi tidak sesuai.'])
                ->withInput($request->only('login'))
                ->with('auth_tab', 'login');
        }

        $request->session()->regenerate();

        /** @var User $user */
        $user = Auth::user();

        return redirect()->route($user->dashboardRoute());
    }

    /**
     * Register a new user with a chosen tournament category (ml or futsal).
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'tournament_category' => ['required', 'in:ml,futsal'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'photo.image' => 'File foto profil harus berupa gambar.',
            'photo.mimes' => 'Format foto profil harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto profil maksimal 2 MB.',
        ]);

        $photoPath = null;

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('users/photos', 'public');
        }

        try {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'tournament_category' => $validated['tournament_category'],
                'photo_path' => $photoPath,
                'password' => $validated['password'],
            ]);
        } catch (Throwable $e) {
            if ($photoPath && Storage::disk('public')->exists($photoPath)) {
                Storage::disk('public')->delete($photoPath);
            }

            throw $e;
        }

        Auth::login($user);
        $request->session()->regenerate();

        $categoryLabel = $user->tournament_category === 'ml' ? 'Mobile Legends' : 'Futsal';

        return redirect()
            ->route($user->dashboardRoute())
            ->with('dashboard_success', "Akun berhasil dibuat untuk kategori {$categoryLabel}! Silakan daftarkan tim kamu di bawah ini.");
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}