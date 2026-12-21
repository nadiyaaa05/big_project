<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function create()
    {
        return view('Auth.login');
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'role' => ['required', 'in:customer,admin'],
        ]);

        if (Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'role' => $credentials['role'],
        ], $request->boolean('remember'))) {

            $request->session()->regenerate();

            $user = Auth::user();

            // Redirect berdasarkan role
            if ($user->role === 'admin') {
                return redirect()
                    ->route('admin.dashboard')
                    ->with('success', 'Login admin berhasil!');
            }

            if ($user->role === 'customer') {
                return redirect()
                    ->intended(route('customer.dashboard'))
                    ->with('success', 'Login berhasil!');
            }

            Auth::logout();

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Role pengguna tidak dikenali.',
                ]);
        }

        return back()->withErrors([
            'email' => 'Email, password, atau role yang Anda masukkan salah.',
        ])->onlyInput('email');
    }



    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Kamu berhasil logout.');
    }
}
