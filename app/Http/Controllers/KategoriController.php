<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index() {
        $kategoris = Kategori::paginate(10); // [cite: 50, 51]
        return view('kategori.index', compact('kategoris'));
    }

    public function store(Request $request) {
        $request->validate([
            'nama_kategori' => 'required',
            'deskripsi' => 'required',
        ]);
        Kategori::create($request->all());
        return redirect()->route('kategori.index')->with('success', 'Data berhasil ditambah');
    }

    public function update(Request $request, Kategori $kategori) {
        $kategori->update($request->all());
        return redirect()->route('kategori.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy(Kategori $kategori) {
        $kategori->delete();
        return redirect()->route('kategori.index')->with('success', 'Data berhasil dihapus');
    }

    public function create() {
    return view('kategori.create');
    }   
}
