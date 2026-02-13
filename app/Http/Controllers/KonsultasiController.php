<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Konsultasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KonsultasiController extends Controller
{

    public function konsultasi()
    {
        $konsultasi = Konsultasi::with('user')
            ->where('user_id', auth()->id())
            ->latest()
            ->get(); 

        return view('dashboard.datakonsultasi', compact('konsultasi'));
    }


    public function create()
    {
        $pembimbings = User::where('role', 'pembimbing')->get();
        return view('dashboard.konsultasi', compact('pembimbings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pembimbing_id' => 'required|exists:users,id',
            'pesan' => 'required|string|max:1000',
            'status' => 'required|in:tersampaikan,pending,selesai',
            'balasan' => 'nullable|string|max:1000'
        ]);

        Konsultasi::create([
            'user_id' => Auth::id(),
            'pembimbing_id' => $request->pembimbing_id,
            'pesan' => $request->pesan,
            'status' => $request->status,
            'balasan' => $request->balasan,
        ]);

        return redirect()->route('konsultasi.create')->with('success', 'Pesan berhasil dikirim ke pembimbing!');
    }
}
