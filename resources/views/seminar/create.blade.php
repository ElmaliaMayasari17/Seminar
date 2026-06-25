@extends('layouts.app')

@section('page-title', 'Tambah Seminar')

@section('content')

<div class="page-header">
    <div>
        <div class="page-title">Tambah <span>Seminar</span></div>
        <p style="font-size:13px; color:var(--muted); margin-top:4px;">Isi detail seminar yang akan diselenggarakan.</p>
    </div>
    <a href="{{ route('seminar.index') }}" class="btn btn-ghost">← Kembali</a>
</div>

@if ($errors->any())
<div class="alert alert-error">
    <strong>Ada kesalahan input:</strong>
    <ul style="margin-top:6px;">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="card" style="max-width:640px; padding:28px;">
    <form action="{{ route('seminar.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori_id" required>
                <option value="">-- Pilih Kategori --</option>
                @if(isset($kategoris) && count($kategoris) > 0)
                    @foreach($kategoris as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                    @endforeach
                @else
                    <option value="" disabled>Data kategori kosong</option>
                @endif
            </select>
        </div>

        <div class="form-group">
            <label>Judul Seminar</label>
            <input type="text" name="judul" placeholder="Masukkan judul seminar" required>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div class="form-group">
                <label>Pembicara</label>
                <input type="text" name="pembicara" placeholder="Nama pembicara" required>
            </div>
            <div class="form-group">
                <label>Kuota Peserta</label>
                <input type="number" name="kuota" placeholder="Contoh: 100" required>
            </div>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div class="form-group">
                <label>Tanggal</label>
                <input type="date" name="tanggal" required>
            </div>
            <div class="form-group">
                <label>Lokasi</label>
                <input type="text" name="lokasi" placeholder="Nama gedung/kota" required>
            </div>
        </div>

        <div class="form-group">
            <label>Poster Seminar</label>
            <input type="file" name="poster" required style="padding:8px;">
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; margin-top:4px;">Simpan Seminar</button>
    </form>
</div>

@endsection