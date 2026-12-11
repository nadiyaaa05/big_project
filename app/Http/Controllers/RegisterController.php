<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string'],
            'password' => [
                'required',
                'confirmed',
            ],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email'=> $validated['email'],
            'phone'=> $validated['phone'],
            'address'=> $validated['address'],
            'password' => Hash::make($validated['password']),
            'role' => 'customer',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/')->with(
            'success',
            'Regitrasi berhasil!!! SELAMAT DATANG DI DAJIDTRCK.'
        );
    }
}
