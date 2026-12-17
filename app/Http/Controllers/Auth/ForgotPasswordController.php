<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ForgotPasswordController extends Controller
{
    public function index()
    {
        return view('Auth.forgot-password');
    }

    public function update(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return back()->withErrors([
                'email' => 'Email tidak ditemukan!',
            ])->withInput();
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);
        // $user->save();

        return redirect()->route('login')->with('success', 'Password berhasil diubah. Silahkan login kembali!!');
    }
}
