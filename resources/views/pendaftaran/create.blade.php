@extends('layouts.app')

@section('page-title', 'Form Pendaftaran')

@section('content')

<div class="page-header">
    <div>
        <div class="page-title">Form <span>Pendaftaran</span></div>
        <p style="font-size:13px; color:var(--muted); margin-top:4px;">Daftarkan peserta ke seminar yang tersedia.</p>
    </div>
    <a href="{{ route('pendaftaran.index') }}" class="btn btn-ghost">← Kembali</a>
</div>

<div class="card" style="max-width:560px; padding:28px;">
    <form action="{{ route('pendaftaran.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Pilih Peserta</label>
            <select name="peserta_id" required>
                <option value="">-- Pilih Peserta --</option>
                @foreach($pesertas as $p)
                    <option value="{{ $p->id }}">{{ $p->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Pilih Seminar</label>
            <select name="seminar_id" required>
                <option value="">-- Pilih Seminar --</option>
                @foreach($seminars as $s)
                    <option value="{{ $s->id }}">{{ $s->judul }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; margin-top:4px;">Daftar Sekarang</button>
    </form>
</div>

@endsection