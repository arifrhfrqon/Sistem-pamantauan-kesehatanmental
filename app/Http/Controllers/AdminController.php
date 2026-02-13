<?php

namespace App\Http\Controllers;

use PDF;
use App\Models\User;
use App\Models\Konsultasi;
use App\Models\Skrining;
use Barryvdh\DomPDF\Facade\Pdf as FacadePdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();

        $totalKonsultasi = Konsultasi::count();

        $totalPembimbing = User::where('role', 'pembimbing')->count();

        $konsultasiInProgress = Konsultasi::where('status', 'in_progress')->count();

        $newUsers = User::whereMonth('created_at', now()->month)->count();

        return view('admin.index', compact(
            'totalUsers',
            'totalKonsultasi',
            'totalPembimbing',
            'konsultasiInProgress',
            'newUsers',
        ));
    }

    public function user()
    {
        $users = User::all();
        return view('admin.user', compact('users'));
    }

    public function createuser()
    {
        return view('admin.tambahuser');
    }
    
    public function storeadmin(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password'      => 'required|string|min:8|confirmed',
            'role'       => 'required|in:admin,santri,pembimbing,pengurus',
            'alamat' => 'required|string|max:255',
            'tgl_lahir' => 'required|date',
            'no_hp' => 'required|string|max:12',
        ]);
    
        User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password'      => Hash::make($request->password),
            'role'       => $request->role, 
            'alamat' => $request->alamat,
            'tgl_lahir' => $request->tgl_lahir,
            'no_hp' => $request->no_hp,
        ]);
    
        return redirect('/user')->with('success', 'User berhasil ditambahkan.');
    }

    public function edituser($id)
    {
        $users = User::findOrFail($id);
        return view('admin.edituser', compact('users'));
    }

    public function updateuser(Request $request, $id)
    {
        $request->validate([
            'username' => 'required',
            'email' => 'required|email',
            'alamat' => 'required|string|max:255',
            'tgl_lahir' => 'required|date',
            'no_hp' => 'required|string|max:12',
        ]);

        $users = User::findOrFail($id);
        $users->update($request->all());

        return redirect('/user')->with('success', 'User berhasil diperbarui.');
    }

    public function destroyuser($id)
    {
        $users = User::findOrFail($id);
        $users->delete();

        return redirect('/user')->with('success', 'User berhasil dihapus.');
    }

    public function datakonsultasi()
    {
        $konsultasi = Konsultasi::with('user')->latest()->get(); 
        return view('admin.datakonsultasi', compact('konsultasi'));
    }

    public function datahasilskrining()
    {
        $skrining = Skrining::with('user')->latest()->get(); 
        return view('admin.dataskrining', compact('skrining'));
    }

    public function profil()
    {
        $user = Auth::user();
        return view('admin.profil', compact('user'));
    }

    public function semuaHasilTes()
    {
        $hasiltes = Skrining::whereNotNull('jawaban')
                            ->latest()
                            ->get();
    
        if ($hasiltes->isEmpty()) {
            return redirect()->back()->with('error', 'Belum ada hasil tes yang diisi.');
        }
    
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
    
        return view('admin.hasiltes', compact('hasiltes', 'pertanyaan'));
    }    

    public function exportPDF()
    {
    $hasiltes = Skrining::whereNotNull('jawaban')->latest()->get();

    if ($hasiltes->isEmpty()) {
        return redirect()->back()->with('error', 'Belum ada hasil tes yang diisi.');
    }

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

    $pdf = FacadePdf::loadView('admin.hasiltes-pdf', compact('hasiltes', 'pertanyaan'));
    
    return $pdf->stream('hasil_tes.pdf');
      
}
}
