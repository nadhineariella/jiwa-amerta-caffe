<?php

namespace App\Http\Controllers;

use App\Models\Langganan;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $reservations = Reservasi::where('user_id', $user->id)->latest()->take(5)->get();
        $payments = Pembayaran::where('user_id', $user->id)->latest()->take(5)->get();
        $subscription = Langganan::where('user_id', $user->id)->first();

        return view('dashboard', compact('user', 'reservations', 'payments', 'subscription'));
    }
}
