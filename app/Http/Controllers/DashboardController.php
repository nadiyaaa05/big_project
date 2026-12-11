<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            return view('admin.dashboard', compact('user'));
        }

        if ($user->role === 'customer') {

            return view('customer.dashboard', compact('user'));
        }

        abort(403, 'Role tidak dikenali.');
    }
}
