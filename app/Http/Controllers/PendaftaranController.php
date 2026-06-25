<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\Seminar;
use App\Models\Peserta;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    public function index() {
        // Menggunakan paginate(10) sesuai poin 8 kuis
        $pendaftarans = Pendaftaran::with(['seminar', 'peserta'])->paginate(10);
        return view('pendaftaran.index', compact('pendaftarans'));
    }

    public function create() {
        $seminars = Seminar::all();
        $pesertas = Peserta::all();
        return view('pendaftaran.create', compact('seminars', 'pesertas'));
    }

    public function store(Request $request) {
        // Validasi wajib pilih peserta dan seminar
        $request->validate([
            'peserta_id' => 'required',
            'seminar_id' => 'required'
        ]);

        Pendaftaran::create([
            'peserta_id'     => $request->peserta_id,
            'seminar_id'     => $request->seminar_id,
            'tanggal_daftar' => now(), // Menyimpan waktu saat ini
        ]);

        return redirect()->route('pendaftaran.index')->with('success', 'Berhasil mendaftar!');
    }

    public function destroy($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        $pendaftaran->delete();
        
        return redirect()->route('pendaftaran.index')->with('success', 'Data berhasil dihapus');
    }
}