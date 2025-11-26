<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Inertia\Inertia;

class AuthController extends Controller
{
    /**
     * Display the registration form.
     */
    public function showRegister()
    {
        return Inertia::render('Auth/Register');
    }

    /**
     * Handle user registration.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Registration successful! Welcome to your trading journal.');
    }

    /**
     * Display the login form.
     */
    public function showLogin()
    {
        return Inertia::render('Auth/Login');
    }

    /**
     * Handle user login.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Handle user logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have been logged out successfully.');
    }

    /**
     * Display the dashboard.
     */
    public function dashboard()
    {
        $user = Auth::user();

        // Get user's real trades for the dashboard
        $userTrades = $user->trades()->latest()->get();

        // Calculate real stats
        $stats = [
            'total_trades' => $user->trades()->count(),
            'total_diary_entries' => $user->diaryEntries()->count(),
            'user_name' => $user->name,
            'member_since' => $user->created_at->format('F Y'),
            'total_profit' => $user->trades()->sum('profit'),
            'win_rate' => $this->calculateWinRate($user->trades()->get()),
        ];

        return Inertia::render('Dashboard', [
            'trades' => $userTrades, // Pass real user trades
            'stats' => $stats
        ]);
    }

    /**
     * Calculate win rate for user trades
     */
    private function calculateWinRate($trades)
    {
        if ($trades->count() === 0) {
            return 0;
        }

        $winningTrades = $trades->where('profit', '>', 0)->count();
        return round(($winningTrades / $trades->count()) * 100, 2);
    }
}
