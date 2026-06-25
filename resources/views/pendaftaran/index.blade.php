@extends('layouts.app')

@section('page-title', 'Pendaftaran')

@section('content')

<div class="page-header">
    <div>
        <div class="page-title">Daftar <span>Pendaftaran</span></div>
        <p style="font-size:13px; color:var(--muted); margin-top:4px;">Semua pendaftaran peserta ke seminar.</p>
    </div>
    <a href="{{ route('pendaftaran.create') }}" class="btn btn-primary">+ Tambah Pendaftaran</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama Peserta</th>
                    <th>Judul Seminar</th>
                    <th style="width:100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendaftarans as $p)
                <tr>
                    <td>
                        <div style="display:flex; align-items:center; gap:10px;">
                            <div style="width:32px;height:32px;background:linear-gradient(135deg,var(--teal),var(--indigo));border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:13px;flex-shrink:0;">
                                {{ strtoupper(substr($p->peserta->nama, 0, 1)) }}
                            </div>
                            <strong>{{ $p->peserta->nama }}</strong>
                        </div>
                    </td>
                    <td>
                        <span style="background:#F0FDF4; color:#166534; font-size:12px; font-weight:600; padding:3px 10px; border-radius:20px;">
                            {{ $p->seminar->judul }}
                        </span>
                    </td>
                    <td>
                        <form action="{{ route('pendaftaran.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="pagination-wrap">
        {{ $pendaftarans->links() }}
    </div>
</div>

@endsection