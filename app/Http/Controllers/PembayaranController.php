<?php

namespace App\Http\Controllers;

use App\Models\Langganan;
use App\Models\Menu;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PembayaranController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login');
        }

        $menus = Menu::all();
        $subscription = Langganan::where('user_id', $user->id)->first();

        return view('pembayaran', compact('user', 'menus', 'subscription'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'total' => 'required|integer|min:0',
            'metode' => 'required|string',
        ]);

        $user = Auth::user();
        $discount = $user ? intval(round($request->total * 0.1)) : 0;
        $finalTotal = $request->total - $discount;

        Pembayaran::create([
            'user_id' => $user->id,
            'total' => $request->total,
            'diskon' => $discount,
            'final_total' => $finalTotal,
            'metode' => $request->metode,
            'status' => 'sukses',
        ]);

        return redirect()->route('dashboard')->with('success', 'Payment processed successfully.');
    }
}
