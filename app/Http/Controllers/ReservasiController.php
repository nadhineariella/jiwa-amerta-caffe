<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservasiController extends Controller
{
    public function create()
    {
        $user = Auth::user();
        return view('reservasi', compact('user'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal' => 'required|date|after_or_equal:today',
            'jam' => 'required',
            'jumlah_orang' => 'required|integer|min:1',
            'catatan' => 'nullable|string|max:500',
        ]);

        Reservasi::create([
            'user_id' => Auth::id(),
            'nama' => $request->nama,
            'tanggal' => $request->tanggal,
            'jam' => $request->jam,
            'jumlah_orang' => $request->jumlah_orang,
            'catatan' => $request->catatan,
            'status' => 'pending',
            'dp' => 50,
        ]);

        return redirect()->route('dashboard')->with('success', 'Reservasi berhasil dibuat. DP 50% diperlukan.');
    }
}
