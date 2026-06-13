<?php

namespace App\Http\Controllers;

use App\Models\Langganan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LanggananController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $subscription = $user ? Langganan::where('user_id', $user->id)->first() : null;

        return view('langganan', compact('user', 'subscription'));
    }

    public function store(Request $request)
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $request->validate([
            'paket' => 'required|in:mingguan,bulanan',
        ]);

        Langganan::updateOrCreate(
            ['user_id' => Auth::id()],
            ['paket' => $request->paket, 'status' => 'aktif']
        );

        return redirect()->route('dashboard')->with('success', 'Langganan berhasil diperbarui.');
    }
}
