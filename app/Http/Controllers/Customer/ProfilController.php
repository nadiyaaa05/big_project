<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
     public function edit(Request $request)
    {
        $user = $request->user();

        return view('customer.profile', compact('user'));
    }
}
