@extends('layouts.app')

@section('page-title', 'Tambah Peserta')

@section('content')

<div class="page-header">
    <div>
        <div class="page-title">Tambah <span>Peserta</span></div>
        <p style="font-size:13px; color:var(--muted); margin-top:4px;">Daftarkan peserta baru ke sistem.</p>
    </div>
    <a href="{{ route('peserta.index') }}" class="btn btn-ghost">← Kembali</a>
</div>

<div class="card" style="max-width:560px; padding:28px;">
    <form action="{{ route('peserta.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" placeholder="Masukkan nama lengkap" required>
        </div>
        <div class="form-group">
            <label>Alamat Email</label>
            <input type="email" name="email" placeholder="contoh@email.com" required>
        </div>
        <div class="form-group">
            <label>Nomor HP</label>
            <input type="text" name="no_hp" placeholder="08xx-xxxx-xxxx" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">Simpan Peserta</button>
    </form>
</div>

@endsection