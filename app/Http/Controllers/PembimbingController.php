<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Konsultasi;
use App\Models\Skrining;
use App\Models\Jadwal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf as FacadePdf;

class PembimbingController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();

        $totalKonsultasi = Konsultasi::count();

        $totalPembimbing = User::where('role', 'pembimbing')->count();

        $konsultasiInProgress = Konsultasi::where('status', 'in_progress')->count();

        $newUsers = User::whereMonth('created_at', now()->month)->count();

        return view('pembimbing.index', compact(
            'totalUsers',
            'totalKonsultasi',
            'totalPembimbing',
            'konsultasiInProgress',
            'newUsers',
        ));
    }

    public function userpembimbing()
    {
        $users = User::all();
        return view('pembimbing.user', compact('users'));
    }

    public function edituserpembimbing($id)
    {
        $users = User::findOrFail($id);
        return view('admin.edituser', compact('users'));
    }

    public function updateuserpembimbing(Request $request, $id)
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

        return redirect('/infousers')->with('success', 'User berhasil diperbarui.');
    }

    public function datakonsultasipembimbing()
    {
        $konsultasi = Konsultasi::with('user')
        ->where('pembimbing_id', auth()->id())
        ->latest()
        ->get(); 

        return view('pembimbing.datakonsultasi', compact('konsultasi'));
    }

    public function editkonsultasi($id)
    {
        $konsultasi = Konsultasi::findOrFail($id);
        $users = User::all(); 
        $pembimbing = User::where('role', 'pembimbing')->get();

        return view('pembimbing.editkonsultasi', compact('konsultasi', 'users', 'pembimbing'));
    }

    public function updatekonsultasi(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'pembimbing_id' => 'required|exists:users,id',
            'pesan' => 'required|string',
            'status' => 'required|string|in:tersampaikan,pending,selesai',
            'balasan' => 'required|string',
        ]);

        $konsultasi = Konsultasi::findOrFail($id);
        $konsultasi->user_id = $request->user_id;
        $konsultasi->pembimbing_id = $request->pembimbing_id;
        $konsultasi->pesan = $request->pesan;
        $konsultasi->status = $request->status;
        $konsultasi->balasan = $request->balasan;
        $konsultasi->save();

        return redirect()->route('datakonsultasipembimbing')->with('success', 'Konsultasi berhasil diperbarui!');
    }

    public function datahasilskriningpembimbing()
    {
        $skrining = Skrining::with('user')->latest()->get(); 
        return view('pembimbing.dataskrining', compact('skrining'));
    }

    public function destroyhasilskrining($id)
    {
        $skrining = Skrining::findOrFail($id);
        $skrining->delete();

        return redirect()->route('datahasilskrining')->with('success', 'Data berhasil dihapus.');
    }

    public function profilpembimbing()
    {
        $user = Auth::user();
        return view('pembimbing.profil', compact('user'));
    }

    public function showjadwal(Request $request) {
        $jadwals = Jadwal::all();
        return view('pembimbing.jadwalpembimbing', compact('jadwals'));
    }

    public function createjadwal()
    {
        return view('pembimbing.tambahjadwal');
    }

    public function storejadwal(Request $request)
    {
        $request->validate([
            'nip' => 'required',
            'nama_pembimbing' => 'required|string|max:100',
            'sesi' => 'required|in:Pagi,Siang,Sore,Malam',
            'ruangan' => 'required|in:a,b,c,d',
        ]);

        Jadwal::create($request->all());

        return redirect()->route('pembimbing.jadwalpembimbing')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function editjadwal($id)
    {
        $jadwal = Jadwal::findOrFail($id);
        return view('pembimbing.editjadwal', compact('jadwal'));
    }

    public function updatejadwal(Request $request, $id)
    {
        $request->validate([
            'nip' => 'required|string|max:20',
            'nama_pembimbing' => 'required|string|max:100',
            'sesi' => 'required|string|max:50',
            'ruangan' => 'required|string|max:50',
        ]);

        $jadwal = Jadwal::findOrFail($id);
        $jadwal->update($request->all());

        return redirect()->route('pembimbing.jadwalpembimbing')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroyjadwal($id)
    {
        $jadwal = Jadwal::findOrFail($id);
        $jadwal->delete();

        return redirect()->route('pembimbing.jadwalpembimbing')->with('success', 'Jadwal berhasil dihapus.');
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

    $pdf = FacadePdf::loadView('pembimbing.hasiltes-pdf', compact('hasiltes', 'pertanyaan'));
    
    return $pdf->stream('hasil_tes.pdf');
      
}

}
