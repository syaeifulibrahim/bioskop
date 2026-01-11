<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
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
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        foreach (User::all() as $user) {
            try {
                if (Crypt::decryptString($user->email) === $request->email) {
                    if (Hash::check($request->password, $user->password)) {
                        Auth::login($user, $request->boolean('remember'));
                        $request->session()->regenerate();

                        // 🔑 Redirect by role
                    if (in_array($user->role, ['admin', 'staff'])) {
                        return redirect()->route('dashboard');
                    }

                    // user biasa
                    return redirect()->route('films.index');
                }
            }
        } catch (\Exception $e) {
            continue;
        }
    }

    return back()->withErrors([
        'email' => 'Email atau password salah',
    ]);
}


    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
