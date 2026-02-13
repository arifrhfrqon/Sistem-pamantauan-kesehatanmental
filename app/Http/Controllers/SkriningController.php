<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Skrining;
use Illuminate\Support\Facades\Auth;

class SkriningController extends Controller
{
    public function index()
    {
        return view('dashboard.skrining');
    }

    public function submit(Request $request)
    {
        $request->validate([
            'jawaban' => 'required|array|min:15|max:15',
            'jawaban.*' => 'required|in:1,2,3,4', 
        ]);

        $totalSkor = array_sum($request->input('jawaban'));

        Skrining::create([
            'user_id' => Auth::id(), 
            'jawaban' => $request->input('jawaban'), 
            'total_skor' => $totalSkor,
        ]);

        return view('dashboard.skrining', compact('totalSkor'));
    }

    public function showProfile()
    {

        $skriningResults = Skrining::where('user_id', Auth::id())->get();

        $pertanyaan = [
            "Saya merasa cemas tanpa alasan yang jelas",
            "Saya sering merasa sedih atau hampa",
            "Saya kehilangan minat pada hal-hal yang biasa saya nikmati",
            "Saya merasa lelah tanpa sebab yang jelas",
            "Saya sulit tidur atau tidur berlebihan",
            "Saya merasa tidak berharga atau bersalah",
            "Saya sulit berkonsentrasi",
            "Saya merasa tidak berdaya menghadapi masalah",
            "Saya menarik diri dari lingkungan sosial",
            "Saya mengalami perubahan nafsu makan",
            "Saya sering merasa panik atau takut",
            "Saya merasa mudah marah atau tersinggung",
            "Saya merasa hidup tidak ada harapan",
            "Saya mengalami gangguan fisik tanpa penyebab medis",
            "Saya memikirkan hal-hal negatif secara terus-menerus"
        ];

        return view('dashboard.skrining', compact('skriningResults', 'pertanyaan'));
    }
}
