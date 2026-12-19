<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\PaketPenyewaan;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $pakets = PaketPenyewaan::latest()->paginate(10);

        return view('customer.landing', compact('pakets'));
    }
}
