@extends('layouts.app')

@section('page-title', 'Tambah Kategori')

@section('content')

<div class="page-header">
    <div>
        <div class="page-title">Tambah <span>Kategori</span></div>
        <p style="font-size:13px; color:var(--muted); margin-top:4px;">Buat kategori seminar baru.</p>
    </div>
    <a href="{{ route('kategori.index') }}" class="btn btn-ghost">← Kembali</a>
</div>

<div class="card" style="max-width:560px; padding:28px;">
    <form action="{{ route('kategori.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Nama Kategori</label>
            <input type="text" name="nama_kategori" placeholder="Contoh: Teknologi, Bisnis..." required>
        </div>
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" placeholder="Tuliskan deskripsi singkat kategori ini..." required></textarea>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">Simpan Kategori</button>
    </form>
</div>

@endsection