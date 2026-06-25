<?php

namespace App\Http\Controllers;

use App\Models\Seminar;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SeminarController extends Controller
{
    public function index(Request $request)
    {
        // Inisialisasi query
        $query = Seminar::query();

        // 1. Fitur Pencarian (Search)
        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('pembicara', 'like', '%' . $request->search . '%');
        }

        // 2. Fitur Filter Kategori
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        // 3. Fitur Filter Tanggal
        if ($request->filled('tanggal')) {
            $query->where('tanggal', $request->tanggal);
        }

        // Pagination 10 data
        $seminars = $query->paginate(10);
        
        // Ambil semua kategori untuk dropdown filter di view
        $kategoris = Kategori::all();
        
        return view('seminar.index', compact('seminars', 'kategoris'));
    }

    public function create() 
    {
        $kategoris = Kategori::all(); 
        return view('seminar.create', compact('kategoris'));
    }

    public function store(Request $request) 
    {
        // Validasi Sesuai Spesifikasi Kuis
        $validatedData = $request->validate([
            'kategori_id' => 'required',
            'judul'       => 'required|min:5',
            'pembicara'   => 'required',
            'tanggal'     => 'required|date',
            'lokasi'      => 'required',
            'kuota'       => 'required|integer|min:1',
            'poster'      => 'required|image|mimes:jpg,png'
        ]);

        // Proses simpan file poster
        $path = $request->file('poster')->store('posters', 'public');
        $validatedData['poster'] = $path;

        Seminar::create($validatedData);

        return redirect()->route('seminar.index')->with('success', 'Data seminar berhasil ditambah');
    }

    public function destroy($id)
    {
        $seminar = Seminar::findOrFail($id);
        
        // Hapus file dari storage
        if ($seminar->poster) {
            Storage::delete('public/' . $seminar->poster);
        }
        
        $seminar->delete();
        return redirect()->route('seminar.index')->with('success', 'Data berhasil dihapus');
    }
}