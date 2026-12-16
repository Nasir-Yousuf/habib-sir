<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return Auth::user()->role === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('home');
        }
        return view('pages.auth.login');
    }

    public function login(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            
            if (Auth::user()->role === 'admin') {
                return redirect()->intended(route('admin.dashboard'))->with('success', 'Welcome back, ' . Auth::user()->name . '!');
            }

            return redirect()->intended(route('home'))->with('success', 'Welcome back, ' . Auth::user()->name . '!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showAdminDemoForm()
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if (! config('app.demo_admin_login')) {
            return redirect()->route('login')
                ->with('info', 'Demo admin access is disabled. Please sign in with your administrator credentials.');
        }

        $hasAccessCode = trim((string) config('app.demo_admin_access_code', '')) !== '';

        return view('pages.auth.admin-demo', compact('hasAccessCode'));
    }

    public function loginAsAdmin(Request $request)
    {
        if (! config('app.demo_admin_login')) {
            return redirect()->route('login')
                ->with('error', 'Demo admin access is disabled. Please sign in with your administrator credentials.');
        }

        $expectedCode = trim((string) config('app.demo_admin_access_code', ''));
        if ($expectedCode === '') {
            return back()->withErrors([
                'access_code' => 'Demo admin access code is not configured on this server. Please use standard administrator credentials.',
            ]);
        }

        $validated = $request->validate([
            'access_code' => 'required|string|max:120',
        ]);

        if (! hash_equals($expectedCode, trim((string) $validated['access_code']))) {
            return back()->withErrors([
                'access_code' => 'Invalid reviewer access code. Please check the code and try again.',
            ])->withInput([]);
        }

        $adminEmail = config('app.admin_seed_email') ?: 'admin@bongotanbo.com';
        $admin = User::where('email', $adminEmail)->first()
            ?? User::where('role', 'admin')->first();

        if (! $admin) {
            // Ensure a demo admin exists even on a freshly migrated database
            $admin = new User([
                'name' => 'Bongo Tanbo Admin',
                'email' => $adminEmail,
                'password' => Hash::make(\Illuminate\Support\Str::random(32)),
            ]);
            $admin->role = 'admin';
            $admin->email_verified_at = now();
            $admin->save();
        }

        Auth::login($admin, true);
        $request->session()->regenerate();

        return redirect(route('admin.dashboard', [], false))
            ->with('success', 'Logged in as ' . $admin->name . '!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('info', 'You have been logged out.');
    }
}
