<?php

namespace App\Http\Controllers;
use App\Models\Peserta;
use Illuminate\Http\Request;

class PesertaController extends Controller
{
    public function index() {
        $pesertas = Peserta::paginate(10);
        return view('peserta.index', compact('pesertas'));
    }

    public function create() {
        return view('peserta.create');
    }

    public function store(Request $request) {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email',
            'no_hp' => 'required',
        ]);
        Peserta::create($request->all());
        return redirect()->route('peserta.index')->with('success', 'Peserta berhasil ditambah');
    }

    public function destroy($id)
    {
    $pesertas = Peserta::findOrFail($id);
    
    // Hapus file poster dari storage jika ada
    if ($pesertas->poster) {
        \Illuminate\Support\Facades\Storage::delete('public/' . $pesertas->poster);
    }
    
    $pesertas->delete();
    return redirect()->route('peserta.index')->with('success', 'Data berhasil dihapus');
    }
}