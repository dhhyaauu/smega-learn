<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\AuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();
        $user = $request->user();

        // Catat audit log login
        AuditLog::record('login', $user->name . ' login ke sistem sebagai ' . $user->role, 'User', $user->id);

        // Arahkan admin ke halaman dashboard admin.
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // Arahkan siswa ke dashboard siswa.
        if ($user->role === 'siswa') {
            return redirect()->route('siswa.dashboard');
        }

        // Arahkan guru BK ke dashboard BK.
        if ($user->role === 'guru_bk') {
            return redirect()->route('bk.dashboard');
        }

        // Logout jika akun tidak memiliki akses yang sesuai.
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->withErrors([
                'email' => 'Akun tidak memiliki akses ke dashboard.',
            ]);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Catat audit log logout sebelum session dihapus
        if (auth()->check()) {
            AuditLog::record('logout', auth()->user()->name . ' logout dari sistem', 'User', auth()->id());
        }

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}