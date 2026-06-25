@extends('layouts.app')

@section('page-title', 'Dashboard')

@section('content')

<div class="page-header">
    <div>
        <div class="page-title">Rekap <span>Data</span></div>
        <p style="font-size:13px; color:var(--muted); margin-top:4px;">Ringkasan keseluruhan sistem seminar.</p>
    </div>
</div>

{{-- Stat Cards --}}
<div style="display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:36px;">
    @php
        $stats = [
            ['title' => 'Kategori',     'value' => $totalKategori,    'icon' => '⊟', 'cls' => 'c1'],
            ['title' => 'Seminar',      'value' => $totalSeminar,     'icon' => '◈', 'cls' => 'c2'],
            ['title' => 'Peserta',      'value' => $totalPeserta,     'icon' => '◉', 'cls' => 'c3'],
            ['title' => 'Pendaftaran',  'value' => $totalPendaftaran, 'icon' => '◎', 'cls' => 'c4'],
        ];
    @endphp

    @foreach($stats as $stat)
    <div class="stat-card {{ $stat['cls'] }}">
        <div class="stat-label">{{ $stat['title'] }}</div>
        <div class="stat-value">{{ $stat['value'] }}</div>
        <div class="stat-icon">{{ $stat['icon'] }}</div>
    </div>
    @endforeach
</div>

{{-- Quick Links --}}
<div style="display:grid; grid-template-columns:repeat(2,1fr); gap:16px;">
    <div class="card" style="padding:24px;">
        <div style="font-size:13px; font-weight:700; text-transform:uppercase; letter-spacing:.07em; color:var(--muted); margin-bottom:14px;">Akses Cepat</div>
        <div style="display:flex; flex-direction:column; gap:8px;">
            <a href="/seminar/create" class="btn btn-primary" style="justify-content:center;">+ Tambah Seminar Baru</a>
            <a href="/peserta/create" class="btn btn-ghost" style="justify-content:center;">+ Daftarkan Peserta</a>
            <a href="/pendaftaran/create" class="btn btn-ghost" style="justify-content:center;">+ Buat Pendaftaran</a>
        </div>
    </div>
    <div class="card" style="padding:24px;">
        <div style="font-size:13px; font-weight:700; text-transform:uppercase; letter-spacing:.07em; color:var(--muted); margin-bottom:14px;">Info Sistem</div>
        <div style="display:flex; flex-direction:column; gap:10px;">
            @foreach($stats as $stat)
            <div style="display:flex; justify-content:space-between; align-items:center; padding:8px 12px; background:var(--bg); border-radius:7px;">
                <span style="font-size:13px; color:var(--muted);">{{ $stat['title'] }}</span>
                <span style="font-size:15px; font-weight:800; color:var(--text);">{{ $stat['value'] }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

@endsection