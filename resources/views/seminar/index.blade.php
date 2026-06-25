@extends('layouts.app')

@section('page-title', 'Seminar')

@section('content')

<div class="page-header">
    <div>
        <div class="page-title">Daftar <span>Seminar</span></div>
        <p style="font-size:13px; color:var(--muted); margin-top:4px;">Kelola semua jadwal seminar.</p>
    </div>
    <a href="{{ route('seminar.create') }}" class="btn btn-primary">+ Tambah Seminar</a>
</div>

{{-- Filter Bar --}}
<form action="{{ route('seminar.index') }}" method="GET" class="filter-bar">
    <input type="text" name="search" placeholder="🔍  Cari judul atau pembicara..." value="{{ request('search') }}" style="flex:1; min-width:180px;">

    <select name="kategori_id">
        <option value="">Semua Kategori</option>
        @foreach($kategoris as $kat)
            <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                {{ $kat->nama_kategori }}
            </option>
        @endforeach
    </select>

    <input type="date" name="tanggal" value="{{ request('tanggal') }}">

    <button type="submit" class="btn btn-primary">Filter</button>
    <a href="{{ route('seminar.index') }}" class="btn btn-ghost">Reset</a>
</form>

<div class="card">
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Judul Seminar</th>
                    <th>Pembicara</th>
                    <th>Kategori</th>
                    <th>Poster</th>
                    <th style="width:100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($seminars as $s)
                <tr>
                    <td><strong>{{ $s->judul }}</strong></td>
                    <td style="color:var(--muted);">{{ $s->pembicara }}</td>
                    <td>
                        <span style="background:#EEF2FF; color:var(--indigo); font-size:11.5px; font-weight:600; padding:3px 10px; border-radius:20px;">
                            {{ $s->kategori->nama_kategori }}
                        </span>
                    </td>
                    <td>
                        <img src="{{ asset('storage/'.$s->poster) }}" class="poster-thumb" alt="poster">
                    </td>
                    <td>
                        <form action="{{ route('seminar.destroy', $s->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="pagination-wrap">
        {{ $seminars->appends(request()->query())->links() }}
    </div>
</div>

@endsection