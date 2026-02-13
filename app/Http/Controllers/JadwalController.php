<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
Use App\Models\Jadwal;

class JadwalController extends Controller
{
    public function index(Request $request) {
        $jadwals = Jadwal::all();
        return view('dashboard.jadwal', compact('jadwals'));
    }
}
